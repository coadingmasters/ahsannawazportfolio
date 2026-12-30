<?php

namespace Tests\Feature;

use App\Support\Cost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_google_can_read_and_find_the_demo(): void
    {
        $html = $this->get('/crm-demo')->assertOk()
            ->assertSee('<title>Live CRM Demo: Try a Custom CRM, No Signup | Ahsan Nawaz</title>', false)
            ->assertSee(['index, follow', '"WebApplication"', '"FAQPage"', 'Demo, invented data', 'Website relaunch', 'Laura Benson'], false)
            ->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('/name="description" content="([^"]+)"/', $html, $text);
        $this->assertGreaterThanOrEqual(120, strlen($text[1]));
        $this->assertLessThanOrEqual(158, strlen($text[1]));

        foreach (['/', '/hubspot-vs-custom-crm', '/services/custom-crm', '/packages/business-system', '/sitemap'] as $page) {
            $this->assertStringContainsString('href="'.route('demo').'"', strstr($this->get($page)->assertOk()->getContent(), '<main'), $page);
        }
        $this->get('/sitemap.xml')->assertSee('<loc>'.route('demo').'</loc>', false);
    }

    public function test_the_price_is_the_one_of_the_cost_tool(): void
    {
        $plan = Cost::read(config('demo.plan'));
        $this->assertSame(config('demo.plan'), $plan['code'], 'A part is missing in config/cost.php');
        $this->get('/crm-demo')->assertSee('$'.number_format($plan['range'][0]).' to $'.number_format($plan['range'][1]))
            ->assertSee(route('book', ['plan' => $plan['code']]), false);
    }

    /** js/demo.js counts on this. */
    public function test_the_invented_data_fits_together(): void
    {
        $demo = config('demo');
        foreach ($demo['kinds'] as $name => $kind) {
            $this->assertCount(5, $kind['steps'], $name);
            $this->assertCount(count($demo['deals']), $kind['what'], $name);
        }
        foreach ($demo['deals'] as [$who, $sum, $step, $by]) {
            $this->assertArrayHasKey($by, $demo['team'], $who);
            $this->assertContains($step, range(0, 4), $who);
        }
        $this->assertCount(5, $demo['before']);
    }
}
