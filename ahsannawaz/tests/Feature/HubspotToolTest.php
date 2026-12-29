<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\Cost;
use App\Support\Rent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HubspotToolTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    public function test_google_can_read_and_find_the_page(): void
    {
        $html = $this->get('/hubspot-vs-custom-crm')->assertOk()
            ->assertSee('<title>HubSpot vs Custom CRM: Cost Calculator | Ahsan Nawaz</title>', false)
            ->assertSee(['index, follow', '"WebApplication"', '"FAQPage"', '"BreadcrumbList"', 'https://www.hubspot.com/pricing/sales', 'I am not a partner of HubSpot'], false)
            ->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('/name="description" content="([^"]+)"/', $html, $text);
        $this->assertGreaterThanOrEqual(120, strlen($text[1]));
        $this->assertLessThanOrEqual(158, strlen($text[1]));

        // A shared result is the same page for Google.
        $this->get('/hubspot-vs-custom-crm?team=20&plan=top')->assertOk()->assertSee('<link rel="canonical" href="'.url('/hubspot-vs-custom-crm').'">', false);
        foreach (['/', '/software-cost-calculator', '/sitemap'] as $page) {
            $this->get($page)->assertSee('href="'.route('hubspot').'"', false);
        }
        $this->get('/sitemap.xml')->assertSee('<loc>'.route('hubspot').'</loc>', false);
    }

    public function test_the_sums_are_right(): void
    {
        // 5 people on Professional: 5 x 90 a month and 1,500 once.
        $this->assertSame(450, Rent::month('sales', 'pro', 5));
        $this->assertSame(1500 + 450 * 36, Rent::hubspot('sales', 'pro', 5, 36));
        // The platform has 6 people inside, only the others cost more.
        $this->assertSame([1300, 1300, 1300 + 4 * 45], array_map(fn ($n) => Rent::month('suite', 'pro', $n), [1, 6, 10]));
        // An own CRM for 6,000 with 30 a month and 15 % a year.
        $this->assertSame(6000 + 360 + 900, Rent::mine(6000, 12));

        $even = Rent::even('sales', 'pro', 8, 5650);
        $this->assertLessThan(Rent::hubspot('sales', 'pro', 8, $even), Rent::mine(5650, $even));
        $this->assertGreaterThanOrEqual(Rent::hubspot('sales', 'pro', 8, $even - 1), Rent::mine(5650, $even - 1));
        $this->assertNull(Rent::even('sales', 'starter', 1, 5650));
    }

    public function test_the_own_crm_has_the_prices_of_the_cost_tool(): void
    {
        foreach (config('hubspot.own') as $size => $own) {
            $this->assertSame($own[2], Rent::own($size)['code'], 'A part is missing in config/cost.php');
        }
        $before = Rent::own('usual')['sum'];
        Setting::put(Cost::KEY, json_encode(['campaigns' => 9000]));
        $this->assertSame($before, Rent::own('usual')['sum']);
        $this->assertSame(Cost::read(config('hubspot.own.large.2'))['range'][1], Rent::own('large')['sum']);
        $this->get('/hubspot-vs-custom-crm')->assertSee('$'.number_format(Rent::own('large')['sum']));
        // The choice comes along into the call.
        $this->get('/book-a-call?plan='.Rent::own('small')['code'])->assertOk()->assertSee('Sales pipeline');
    }
}
