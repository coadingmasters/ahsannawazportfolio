<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\Cost;
use App\Support\Packages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CostToolTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    public function test_google_can_read_and_find_the_page(): void
    {
        $html = $this->get('/software-cost-calculator')->assertOk()
            ->assertSee('<title>Software Cost Calculator: CRM, SaaS, Web | Ahsan Nawaz</title>', false)
            ->assertSee(['index, follow', '"WebApplication"', '"FAQPage"', '"BreadcrumbList"', 'From $4,500, 3 to 6 weeks', 'From $900, 2 to 3 weeks'], false)
            ->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('/name="description" content="([^"]+)"/', $html, $text);
        $this->assertGreaterThanOrEqual(120, strlen($text[1]));
        $this->assertLessThanOrEqual(158, strlen($text[1]));

        // A shared plan is the same page for Google, and every part is in the text without a script.
        $this->get('/software-cost-calculator?plan=fix.speed')->assertOk()->assertSee('<link rel="canonical" href="'.url('/software-cost-calculator').'">', false);
        foreach (config('cost.parts') as $part) {
            $this->assertStringContainsString(e($part[0]), $html);
        }
        $this->get('/packages/saas-and-crm-platform')->assertSee('href="'.route('cost', ['kind' => 'saas']).'"', false);
        foreach (['/packages', '/laravel-developer-usa', '/sitemap'] as $page) {
            $this->get($page)->assertSee('href="'.route('cost').'"', false);
        }
        $this->get('/sitemap.xml')->assertSee('<loc>'.route('cost').'</loc>', false);
    }

    public function test_the_list_is_complete(): void
    {
        $used = [];
        foreach (config('cost.kinds') as $kind) {
            $this->assertSame([], array_diff($kind['parts'], array_keys(config('cost.parts'))));
            $this->assertSame([], array_diff($kind['in'], $kind['parts']));
            $used = array_merge($used, $kind['parts']);
        }
        $this->assertSame([], array_diff(array_keys(config('cost.parts')), $used));
        foreach (config('cost.parts') as $key => $part) {
            $this->assertMatchesRegularExpression('/^[a-z]+$/', $key);
            $this->assertTrue(! isset($part[4]) || config("screens.{$part[4]}") !== null);
        }
    }

    public function test_the_usual_choice_costs_what_the_package_costs(): void
    {
        foreach ([[], ['business-system' => 7000, 'launch-website' => 1100]] as $new) {
            Setting::put(Packages::KEY, json_encode($new + Packages::prices()));
            foreach (Cost::kinds() as $key => $kind) {
                $plan = Cost::read($key.'.'.implode('.', $kind['in']));
                $this->assertSame(Packages::prices()[$kind['package']], $plan['sum']);
                $this->assertSame($kind['weeks'], $plan['weeks']);
            }
        }

        // Without a package price, and with one below the parts, the base still has a price.
        Setting::put(Packages::KEY, json_encode(['business-system' => 100]));
        $this->assertSame([600, 1000], [Cost::kinds()['website']['start'], Cost::kinds()['crm']['start']]);
    }

    public function test_a_plan_from_the_address_is_read_with_care(): void
    {
        $plan = Cost::read('crm.reports.pipeline.connect-99.evil.shop~portal.pipeline');
        $this->assertSame(['pipeline' => 1, 'reports' => 1, 'connect' => 6], $plan['now']);
        $this->assertSame(['portal' => 1], $plan['later']);
        $this->assertSame('crm.pipeline.reports.connect-6~portal', $plan['code']);
        $this->assertSame(2000 + 700 + 650 + 6 * 350, $plan['sum']);

        foreach ([null, '', 'evil', ['crm'], 'crm<b>', str_repeat('crm.', 200), '~', '.'] as $bad) {
            $this->assertNull(Cost::read($bad));
        }
        foreach (['?plan[]=x', '?plan=<script>', '?plan=evil', '?kind[]=x', '?kind=saas'] as $query) {
            $this->get('/software-cost-calculator'.$query)->assertOk()->assertDontSee('<script>">', false);
        }
    }

    public function test_the_plan_comes_along_into_a_call_a_message_and_whatsapp(): void
    {
        $code = 'saas.tenants.plans~api';
        $words = ['My plan from the cost tool: A SaaS product', 'First version: SaaS core, Own space for each customer, Plans and billing', 'Later: API for a mobile app', 'Rough price: $7,300 to $9,150'];
        $html = $this->get('/book-a-call?plan='.$code)->assertOk()->assertSee($words)->getContent();
        $this->assertMatchesRegularExpression('/name="topic" value="saas"\s+checked/', $html);
        $this->get('/contact?plan='.$code)->assertOk()->assertSee($words);
        $this->get('/whatsapp?plan='.$code)->assertOk()->assertSee($words);
        foreach (['/book-a-call', '/contact', '/whatsapp'] as $page) {
            $this->get($page.'?plan=evil')->assertOk()->assertDontSee('My plan from the cost tool');
            $this->get($page.'?plan[]=x')->assertOk();
        }
    }

    public function test_the_owner_sets_the_price_of_each_part(): void
    {
        $this->post('/admin/settings/cost', ['part' => ['portal' => 5]])->assertRedirect('/admin/login');

        $this->actingAs(User::firstOrFail());
        $this->get('/admin/settings')->assertOk()->assertSee(['Cost Tool Prices', 'Client portal']);
        $this->post('/admin/settings/cost', ['part' => ['portal' => 'cheap']])->assertSessionHasErrorsIn('cost', 'part.portal');
        $this->post('/admin/settings/cost', ['part' => ['other' => 5]])->assertSessionHasErrorsIn('cost', 'part');
        $this->assertSame([], Cost::saved());

        $this->post('/admin/settings/cost', ['part' => ['portal' => '1234', 'pipeline' => '']])->assertSessionHasNoErrors();
        $this->assertSame(['portal' => 1234], Cost::saved());
        $this->get('/software-cost-calculator')->assertSee('$1,234')->assertSee('$700');
    }
}
