<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Support\WhatsAppAlerts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Meta is only played here, nothing leaves the computer. */
class WhatsAppAlertsTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    private const TOKEN = 'EAAsecretTokenOnlyForTests';

    /** @var array<string, array{0: array, 1: int}> what Meta answers */
    private array $meta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutDefer();
        $this->meta = ['number' => [['display_phone_number' => '+1 555 000 0000'], 200], 'list' => [['data' => []], 200], 'made' => [['id' => '9', 'status' => 'PENDING'], 200], 'sent' => [['messages' => [['id' => 'wamid.x']]], 200]];
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $r) {
            $key = str_contains($r->url(), 'message_templates') ? ($r->method() === 'POST' ? 'made' : 'list') : ($r->method() === 'POST' ? 'sent' : 'number');

            return Http::response(...$this->meta[$key]);
        }]);
    }

    private function save(array $more = [])
    {
        return $this->actingAs(User::first())->post('/admin/alerts/whatsapp', $more + ['wa_on' => '1', 'wa_to' => '0314 0525292', 'wa_phone' => '1055555555', 'wa_account' => '2066666666', 'wa_token' => self::TOKEN, 'wa_types' => ['message', 'call'], 'wa_names' => '0']);
    }

    private function write()
    {
        return $this->post('/contact', ['name' => "Test\nPerson", 'email' => 'person@example.com', 'project' => 'crm', 'timeline' => 'Within 1 month', 'message' => 'A secret plan for a new system.']);
    }

    private function sent(): array
    {
        return Http::recorded(fn (Request $r) => str_ends_with($r->url(), '/messages'))->map(fn ($pair) => $pair[0])->values()->all();
    }

    public function test_only_the_signed_in_owner_can_touch_it(): void
    {
        $this->post('/admin/alerts/whatsapp')->assertRedirect('/admin/login');
        $this->post('/admin/alerts/whatsapp/test')->assertRedirect('/admin/login');
        $this->delete('/admin/alerts/whatsapp')->assertRedirect('/admin/login');
        Http::assertNothingSent();
    }

    public function test_the_connection_is_checked_the_text_handed_in_and_the_token_locked(): void
    {
        $this->save()->assertSessionHasNoErrors()->assertSessionHas('success');

        Http::assertSent(fn (Request $r) => $r->method() === 'POST' && str_ends_with($r->url(), '/2066666666/message_templates') && $r['category'] === 'UTILITY' && $r->hasHeader('Authorization', 'Bearer '.self::TOKEN));
        $this->assertFalse(WhatsAppAlerts::box()['ready']);
        $this->assertSame('923140525292', WhatsAppAlerts::box()['to']);
        $this->assertStringNotContainsString(self::TOKEN, Setting::where('key', 'alerts:whatsapp')->value('value'));
        $this->get('/admin/settings')->assertOk()->assertSee('Meta checks the text')->assertDontSee(self::TOKEN);

        // Saved again without the token, and the text is approved by now: nothing is handed in twice.
        $this->meta['list'] = [['data' => [['name' => 'website_alert', 'language' => 'en_US', 'status' => 'APPROVED']]], 200];
        $this->save(['wa_token' => ''])->assertSessionHasNoErrors();
        $this->assertTrue(WhatsAppAlerts::box()['ready']);
        $this->assertCount(1, Http::recorded(fn (Request $r) => $r->method() === 'POST' && str_contains($r->url(), 'message_templates')));
    }

    public function test_a_wrong_token_is_not_saved_and_not_kept(): void
    {
        $this->meta['number'] = [['error' => ['code' => 190, 'message' => 'x']], 401];
        $this->save()->assertSessionHasErrorsIn('wa', ['wa_token']);
        $this->assertNull(WhatsAppAlerts::box());
        $this->assertStringNotContainsString(self::TOKEN, json_encode(session()->all()));

        // The same when a field is wrong before Meta is asked
        $this->save(['wa_phone' => 'abc/../me'])->assertSessionHasErrorsIn('wa', ['wa_phone']);
        $this->assertStringNotContainsString(self::TOKEN, json_encode(session()->all()));
        $this->save(['wa_types' => ['everything']])->assertSessionHasErrorsIn('wa', ['wa_types.0']);
    }

    public function test_a_message_goes_to_whatsapp_without_private_words(): void
    {
        $this->save();
        $this->write()->assertSessionHas('contact_success');

        $this->assertCount(1, $this->sent());
        $body = $this->sent()[0]->data();
        $this->assertSame('923140525292', $body['to']);
        $this->assertSame(['New message', 'Custom CRM project, within 1 month'], array_column($body['template']['components'][0]['parameters'], 'text'));
        $this->assertStringNotContainsStringIgnoringCase('person', json_encode($body));

        $this->save(['wa_names' => '1']);
        $this->write();
        $this->assertSame('Test Person, Custom CRM project, within 1 month', $this->sent()[1]['template']['components'][0]['parameters'][1]['text']);
        $this->assertStringNotContainsString('secret plan', json_encode($this->sent()[1]->data()));
    }

    public function test_only_the_chosen_kinds_are_sent(): void
    {
        $this->save(['wa_types' => ['reader']]);
        $this->write();
        $this->assertCount(0, $this->sent());
        $this->post('/newsletter', ['email' => 'reader@example.com']);
        $this->assertCount(1, $this->sent());

        $this->save(['wa_on' => '0', 'wa_types' => ['message']]);
        $this->write();
        $this->assertCount(1, $this->sent());
    }

    public function test_trouble_at_meta_is_shown_to_the_owner_and_never_to_a_visitor(): void
    {
        $this->save();
        $this->meta['sent'] = [['error' => ['code' => 131030]], 400];
        $this->write()->assertSessionHas('contact_success');
        $this->assertSame(1, ContactMessage::count());
        $this->get('/admin/settings')->assertSee('The last alert did not go out')->assertSee('API Setup page');
        $this->post('/admin/alerts/whatsapp/test')->assertSessionHas('error');

        $this->meta['sent'] = [['messages' => [['id' => 'wamid.x']]], 200];
        $this->post('/admin/alerts/whatsapp/test')->assertSessionHas('success');
        $this->get('/admin/settings')->assertSee('WhatsApp alerts are on')->assertDontSee('did not go out');
    }

    public function test_a_flood_costs_no_fortune_and_the_connection_can_be_removed(): void
    {
        $this->save();
        for ($i = 0; $i < 80; $i++) {
            WhatsAppAlerts::send('message', 'New message', 'x');
        }
        $this->assertCount(60, $this->sent());

        $this->delete('/admin/alerts/whatsapp')->assertSessionHas('success');
        $this->assertNull(WhatsAppAlerts::box());
        $this->assertFalse(WhatsAppAlerts::send('message', 'New message', 'x'));
    }
}
