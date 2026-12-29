<?php

namespace Tests\Feature;

use App\Models\AlertDevice;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Support\Alerts;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Minishlink\WebPush\MessageSentReport;
use Minishlink\WebPush\SubscriptionInterface;
use Minishlink\WebPush\WebPush;
use Tests\TestCase;

/** Nothing leaves the computer here: a stand-in keeps the alerts in memory. */
class AlertsTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    /** @var array<int, array{to: string, title: string, text: string, url: string}> */
    private array $sent = [];

    private int $answer = 201;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutDefer();
        Setting::put('alerts:keys', json_encode(['public' => str_repeat('B', 87), 'private' => Crypt::encryptString('only for tests')]));
        $push = $this->createStub(WebPush::class);
        $push->method('sendOneNotification')->willReturnCallback(function (SubscriptionInterface $to, ?string $payload) {
            $this->sent[] = ['to' => $to->getEndpoint()] + json_decode($payload, true);

            return new MessageSentReport(new Request('POST', $to->getEndpoint()), new Response($this->answer), $this->answer === 201);
        });
        $this->app->instance('alerts.push', $push);
    }

    private function sub(string $id = 'one', string $host = 'https://fcm.googleapis.com/fcm/send/'): array
    {
        return ['endpoint' => $host.$id, 'keys' => ['p256dh' => str_repeat('B', 87), 'auth' => str_repeat('a', 22)]];
    }

    private function device(string $id = 'one'): AlertDevice
    {
        $sub = $this->sub($id);

        return AlertDevice::create(['user_id' => User::factory()->create()->id, 'name' => 'Android phone, Chrome', 'hash' => hash('sha256', $sub['endpoint']), 'endpoint' => $sub['endpoint'], 'p256dh' => $sub['keys']['p256dh'], 'auth' => $sub['keys']['auth']]);
    }

    private function write(array $more = [])
    {
        return $this->post('/contact', $more + ['name' => 'Test Person', 'email' => 'person@example.com', 'project' => 'crm', 'timeline' => 'Within 1 month', 'message' => 'A secret plan for a new system.']);
    }

    public function test_only_the_signed_in_owner_can_touch_the_alerts(): void
    {
        $device = $this->device();
        $this->postJson('/admin/alerts', $this->sub('two'))->assertUnauthorized();
        $this->post('/admin/alerts/test')->assertRedirect('/admin/login');
        $this->post('/admin/alerts/names', ['alert_names' => '1'])->assertRedirect('/admin/login');
        $this->delete("/admin/alerts/{$device->id}")->assertRedirect('/admin/login');

        $this->assertSame(1, AlertDevice::count());
        $this->assertFalse(Alerts::names());
        $this->assertSame([], $this->sent);
    }

    public function test_a_phone_signs_up_once_and_its_keys_are_locked(): void
    {
        $this->actingAs(User::factory()->create());
        $this->postJson('/admin/alerts', $this->sub())->assertOk()->assertJson(['ok' => true]);
        $this->postJson('/admin/alerts', $this->sub())->assertOk();

        $this->assertSame(1, AlertDevice::count());
        $this->assertSame('Alerts are on', $this->sent[0]['title']);
        $row = (array) DB::table('alert_devices')->first();
        foreach (['endpoint' => 'fcm.googleapis.com', 'p256dh' => 'BBBB', 'auth' => 'aaaa'] as $column => $secret) {
            $this->assertStringNotContainsString($secret, $row[$column]);
        }
        $this->get('/admin/settings')->assertOk()->assertSee('Phone Alerts')->assertSee('Send a Test Alert')->assertDontSee('fcm.googleapis.com');
    }

    public function test_only_real_push_services_are_accepted(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['http://fcm.googleapis.com/x/', 'https://127.0.0.1/', 'https://fcm.googleapis.com.evil.example/', 'https://evilpush.apple.com.example/', 'https://notpush.apple.com/', 'https://me@fcm.googleapis.com/', 'https://fcm.googleapis.com:8443/'] as $host) {
            $this->postJson('/admin/alerts', $this->sub('x', $host))->assertUnprocessable();
        }
        foreach (['https://web.push.apple.com/', 'https://updates.push.services.mozilla.com/wpush/v2/', 'https://wns2-by3p.notify.windows.com/w/'] as $host) {
            $this->postJson('/admin/alerts', $this->sub('x', $host))->assertOk();
        }
        $this->assertSame(3, AlertDevice::count());
    }

    public function test_the_other_devices_hear_about_a_new_one(): void
    {
        $this->device('old');
        $this->actingAs(User::first())->postJson('/admin/alerts', $this->sub('new'))->assertOk();

        $this->assertContains('New device added', array_column($this->sent, 'title'));
        $this->assertSame('https://fcm.googleapis.com/fcm/send/old', collect($this->sent)->firstWhere('title', 'New device added')['to']);
    }

    public function test_a_message_rings_the_phone_without_private_words(): void
    {
        $this->device();
        $this->write()->assertSessionHas('contact_success');

        $this->assertCount(1, $this->sent);
        $this->assertSame('New message', $this->sent[0]['title']);
        $this->assertSame('Custom CRM project, within 1 month', $this->sent[0]['text']);
        $this->assertSame('/admin/messages/'.ContactMessage::first()->id, $this->sent[0]['url']);
        $this->assertStringNotContainsString('person', strtolower(json_encode($this->sent)));

        Alerts::showNames(true);
        $this->write();
        $this->assertSame('Test Person · Custom CRM project, within 1 month', $this->sent[1]['text']);
        $this->assertStringNotContainsString('secret', json_encode($this->sent));
        $this->assertStringNotContainsString('example.com', json_encode($this->sent));
    }

    public function test_the_site_makes_its_own_key_once_and_locks_the_private_half(): void
    {
        if (! @openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC])) {
            $this->markTestSkipped('OpenSSL has no settings file on this computer.');
        }
        Setting::forget('alerts:keys');
        $key = Alerts::publicKey();

        $this->assertSame(87, strlen($key));
        $this->assertSame($key, Alerts::publicKey());
        $saved = json_decode(Setting::get('alerts:keys'), true);
        $this->assertSame(43, strlen(Crypt::decryptString($saved['private'])));
    }

    public function test_a_robot_in_the_hidden_field_rings_nothing(): void
    {
        $this->device();
        $this->write(['website' => 'spam']);
        $this->assertSame([], $this->sent);
    }

    public function test_a_new_reader_rings_once(): void
    {
        $this->device();
        $this->post('/newsletter', ['email' => 'reader@example.com']);
        $this->post('/newsletter', ['email' => 'reader@example.com']);
        $this->assertSame(['New newsletter reader'], array_column($this->sent, 'title'));
    }

    public function test_a_lost_device_is_forgotten_and_a_visitor_never_notices_trouble(): void
    {
        $device = $this->device();
        $this->answer = 500;
        $this->write()->assertSessionHas('contact_success');
        $this->assertNotNull($device->fresh()->failed_at);

        $this->answer = 410;
        $this->write()->assertSessionHas('contact_success');
        $this->assertSame(0, AlertDevice::count());
        $this->assertSame(2, ContactMessage::count());
    }

    public function test_a_flood_does_not_ring_all_day(): void
    {
        $this->device();
        for ($i = 0; $i < 60; $i++) {
            Alerts::send('New message', 'x', '/admin/dashboard');
        }
        $this->assertCount(40, $this->sent);
    }
}
