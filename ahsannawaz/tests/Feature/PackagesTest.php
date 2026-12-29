<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\Packages;
use App\Support\Social;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_page_shows_every_offer_and_is_linked_in_the_menu(): void
    {
        $this->get('/')->assertSee('href="'.route('packages').'"', false);
        $page = $this->get('/packages')->assertOk()->assertSee(['"OfferCatalog"', '"FAQPage"', '"BreadcrumbList"'], false);

        foreach (config('packages.packages') + config('packages.addons') as $key => $offer) {
            $page->assertSee($offer['name'])->assertSee('id="'.$key.'"', false);
            $page->assertSee(isset($offer['points']) ? route('package', $key) : e(route('contact', ['package' => $key])).'#contact', false);
        }
        // Every subject has a section of its own.
        $page->assertSeeInOrder(['id="packages"', 'id="compare"', 'id="all-services"', 'id="how-it-works"', 'id="add-ons"', 'id="work"', 'id="faq"'], false);
        $this->get('/sitemap.xml')->assertSee(route('packages'));
        $this->get('/sitemap')->assertSee(route('packages'));
    }

    public function test_prices_are_shown_only_when_the_owner_wrote_them(): void
    {
        Setting::forget(Packages::KEY);
        $this->get('/packages')->assertSee('Custom Quote')->assertDontSee('"lowPrice"', false);
        $this->post('/admin/settings/prices', ['price' => ['business-system' => 2500]])->assertRedirect('/admin/login');

        $this->actingAs(User::firstOrFail());
        $this->get('/admin/settings')->assertOk()->assertSee('Package Prices');
        $this->post('/admin/settings/prices', ['price' => ['business-system' => 'cheap']])->assertSessionHasErrorsIn('prices', 'price.business-system');
        $this->post('/admin/settings/prices', ['price' => ['other' => 5]])->assertSessionHasErrorsIn('prices', 'price');
        $this->assertSame([], Packages::prices());

        $this->post('/admin/settings/prices', ['price' => ['business-system' => '2500', 'launch-website' => '']])->assertSessionHasNoErrors();
        $this->assertSame(['business-system' => 2500], Packages::prices());
        $this->get('/packages')->assertSee('$2,500')->assertSee('"lowPrice":2500', false)->assertSee('Custom Quote');
    }

    public function test_the_chosen_package_is_written_into_the_messages(): void
    {
        $this->get('/contact?package=saas-and-crm-platform')->assertOk()->assertSee('I am interested in: SaaS and CRM Platform.');
        $this->get('/whatsapp?package=business-system')->assertOk()->assertSee('I am interested in "Business System" from your packages.');
        foreach (['/contact?package=<b>x</b>', '/contact?package[]=x', '/whatsapp?package[]=x', '/whatsapp?package=evil'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('I am interested in');
        }

        Setting::put(Social::KEY, json_encode(['whatsapp' => '']));
        $this->get('/packages')->assertOk()->assertDontSee('wa.me');
    }

    public function test_only_a_review_with_a_source_is_shown(): void
    {
        Testimonial::query()->delete();
        $this->get('/packages')->assertSee('See the Case Studies');
        $say = Testimonial::create(['name' => 'Some Client', 'quote' => 'A review without a source.', 'rating' => 5, 'is_active' => true]);
        $this->get('/packages')->assertDontSee('Some Client');
        $say->update(['link' => 'https://example.com/review']);
        $this->get('/packages')->assertSee('Some Client')->assertSee('https://example.com/review');
    }

    public function test_every_tab_has_its_own_card(): void
    {
        $html = $this->get('/packages')->assertOk()->getContent();
        foreach (config('packages.needs') as [$name, , $to]) {
            $this->assertStringContainsString('data-to="'.$to.'"', $html);
            $this->assertStringContainsString('data-spot="'.$to.'"', $html);
            $this->assertStringContainsString('For '.$name, $html);
        }
        $this->assertStringContainsString(route('service', config('packages.fix.link')), $html);
    }
}
