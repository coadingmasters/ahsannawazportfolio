<?php

namespace Tests\Feature;

use App\Support\Mail\Dkim;
use App\Support\Mail\Dmarc;
use App\Support\Mail\Dns;
use App\Support\Mail\MailCheck;
use App\Support\Mail\Spf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** The free email check with an invented DNS. No test asks a real server. */
class MailCheckTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    // Public halves of keys made only for this test.
    private const KEY_2048 = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAjxIxiKiuq7Hp6gwC3/+zUa+4FRkvyWfBLOxuuvR2zFhcxQZlKM2Gd6yf8z3pcbC+Le90jY0yWOJ4AzGY2adPHkpXA3zfVdeRfbkt7O/uhDan3U1YShCL9ShgmcAoF2ehcG+6P9bxlVBb7JDdqFnE66VOYN7+NTpxUnAN8LZ1GGuffc6pyjFAZJal/ghUeWyt2wa2pv71Ho08EvbDRK+EDHX2tPSEJOl7Tm+OHq1kdx94O8bgkgyag4Hqr2BRrG+ZPWLWktGwCeF5z/kgpNhzDO6BC5seQNodK0C+ijnIFFo0skzqZH5tE4upNf5fXHPHuEa5Geb3VXHm+w0rDESAowIDAQAB';

    private const KEY_1024 = 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQDHKZk19vJ02WQ+LEUdbfwnZ77zXIQ4iTBMMS5M3tFDDLVoK4MzGM01jpzZrbEt2hVWOxan3j4yum9XBHdRJ5GwBURnrj+YMijoHWwrvdkOcq8ghjJSgoc4bXmCvu+rT4xxtREVeqhVLzRzfkmTj82KRXyIy7PBSqvHqVw5OetLVQIDAQAB';

    private const KEY_768 = 'MHwwDQYJKoZIhvcNAQEBBQADawAwaAJhAM7ZfiZHDTHpHL8AMtU3GUqSFfNQYQYqvL8BDBhJ63OeO71viQEElD6qc3MEZ2CRZka1XclplsYbbkQ5w3iMfCO7jgQqb95GQ1SLjo5wpVPafUzj7NAwAnX46HciSLzYQwIDAQAB';

    protected function setUp(): void
    {
        parent::setUp();
        config(['mailcheck.live' => true]);
    }

    public function test_while_it_is_hidden_no_page_leads_to_it_and_visitors_get_the_email_service(): void
    {
        config(['mailcheck.live' => false]);
        $this->get('/email-domain-check')->assertStatus(302)->assertRedirect(route('service', 'postal-smtp'));
        $this->postJson('/email-domain-check', ['domain' => 'acme.com'])->assertNotFound();
        foreach (['/', '/services/postal-smtp', '/services/email-outreach', '/crm-demo', '/sitemap', '/sitemap.xml'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('email-domain-check');
        }
        // The owner can still look at it.
        $this->actingAs(\App\Models\User::factory()->create())->get('/email-domain-check')->assertOk()->assertSee('Can Somebody Send');
    }

    /** @var array{0: array, 1: array, 2: bool} the lines, the names that exist, and if the first service answers */
    private array $world = [];

    /** @param array<string, string|list<string>> $lines "TXT name" => the answers. A name with other names below it exists too. */
    private function dns(array $lines, bool $google = true): void
    {
        $names = [];
        foreach (array_keys($lines) as $key) {
            for ($name = explode(' ', $key)[1]; $name !== ''; $name = str_contains($name, '.') ? substr(strstr($name, '.'), 1) : '') {
                $names[$name] = true;
            }
        }
        // Laravel keeps the first fake for a whole test, so the invented DNS is changed and not the fake.
        $before = $this->world;
        $this->world = [$lines, $names, $google];
        $before || Http::fake(function (Request $request) {
            [$lines, $names, $google] = $this->world;
            $url = parse_url($request->url());
            $this->assertContains($url['host'], ['dns.google', 'cloudflare-dns.com'], 'Only the two DNS services may be asked.');
            parse_str($url['query'], $ask);
            if ($url['host'] === 'dns.google' && ! $google) {
                return Http::response('down', 503);
            }
            $type = ['A' => 1, 'NS' => 2, 'MX' => 15, 'TXT' => 16][$ask['type']];
            $answer = [];
            if (isset($lines["CNAME {$ask['name']}"])) {
                $answer[] = ['type' => 5, 'data' => $lines["CNAME {$ask['name']}"].'.'];
            }
            foreach ((array) ($lines["{$ask['type']} {$ask['name']}"] ?? []) as $data) {
                $answer[] = ['type' => $type, 'data' => $data];
            }
            $there = isset($names[$ask['name']]) && ! (count($answer) === 1 && $answer[0]['type'] === 5);

            return Http::response(['Status' => $there ? 0 : 3, 'Answer' => $answer]);
        });
    }

    private function dmarc(string $domain, array $lines): Dmarc
    {
        $this->dns($lines);

        return new Dmarc(new Dns, $domain);
    }

    private function spf(string $line, array $more = []): Spf
    {
        $this->dns(['TXT acme.com' => $line] + $more);

        return new Spf(new Dns, 'acme.com');
    }

    private const FINE = [
        'NS acme.com' => 'ada.ns.cloudflare.com.', 'MX acme.com' => '1 smtp.google.com.', 'A smtp.google.com' => '142.250.1.1',
        'TXT acme.com' => 'v=spf1 include:_spf.google.com ~all', 'TXT _spf.google.com' => 'v=spf1 ip4:35.190.247.0/24 ~all',
        'TXT google._domainkey.acme.com' => 'v=DKIM1; k=rsa; p='.self::KEY_2048,
    ];

    public function test_what_people_type_becomes_a_clean_domain(): void
    {
        foreach ([
            'https://www.Acme.com/contact?x=1#top' => 'acme.com', ' sales@acme.co.uk ' => 'acme.co.uk', 'acme.com:8080' => 'acme.com', 'Ahsan <me@acme.com>' => 'acme.com',
            'mailto:me@acme.com?subject=hi' => 'acme.com', 'münchen.de' => 'xn--mnchen-3ya.de', 'mail.acme.com.' => 'mail.acme.com',
        ] as $typed => $clean) {
            $this->assertSame($clean, MailCheck::clean($typed), $typed);
        }
        foreach (['', 'acme', 'localhost', '127.0.0.1', '[::1]', 'server.local', 'db.internal', 'a b.com', 'acme..com', '-acme.com', 'acme.com;ls', str_repeat('a', 64).'.com', str_repeat('abc.', 90).'com'] as $wrong) {
            $this->assertNull(MailCheck::clean($wrong), $wrong);
        }
    }

    public function test_spf_is_followed_to_the_end(): void
    {
        $fine = $this->spf('v=spf1 mx include:one.com ip4:10.0.0.0/24 ip4:10.0.0.128/25 -all', ['MX acme.com' => '1 mx.acme.com.', 'TXT one.com' => 'v=spf1 include:two.com ?all', 'TXT two.com' => 'v=spf1 ip4:1.2.3.4 ~all']);
        $this->assertSame([3, '-', [], 257, true], [$fine->lookups, $fine->end, $fine->faults, $fine->addresses(), $fine->works()]);

        // The end comes from the line it hands over to, never from an include.
        $this->assertSame('~', $this->spf('v=spf1 redirect=one.com', ['TXT one.com' => 'v=spf1 redirect=two.com', 'TXT two.com' => 'v=spf1 ~all'])->end);
        $this->assertSame('?', $this->spf('v=spf1 include:one.com', ['TXT one.com' => 'v=spf1 -all'])->end);
        $this->assertSame('-', $this->spf('v=spf1 -all redirect=one.com', ['TXT one.com' => 'v=spf1 +all'])->end);
    }

    public function test_spf_finds_an_open_door_even_in_the_line_of_another_company(): void
    {
        $this->assertSame('+all', $this->spf('v=spf1 ip4:1.2.3.4 all')->open);
        $this->assertSame('+all in the line of two.com', $this->spf('v=spf1 include:one.com -all', ['TXT one.com' => 'v=spf1 include:two.com -all', 'TXT two.com' => 'v=spf1 +all'])->open);
        $this->assertSame('ip4:0.0.0.0/0', $this->spf('v=spf1 ip4:0.0.0.0/0 -all')->open);
        // A minus before the include lets nobody in.
        $this->assertNull($this->spf('v=spf1 -include:one.com ~all', ['TXT one.com' => 'v=spf1 +all'])->open);
        $this->assertNull($this->spf('v=spf1 include:one.com ~all', ['TXT one.com' => 'v=spf1 ?all'])->open);
    }

    public function test_spf_faults_are_named(): void
    {
        $many = ['TXT acme.com' => 'x'];
        foreach (range(1, 11) as $i) {
            $many["TXT s{$i}.com"] = 'v=spf1 ip4:1.2.3.4 -all';
        }
        $this->assertStringContainsString('needs 11 DNS lookups', $this->spf('v=spf1 '.implode(' ', array_map(fn ($i) => "include:s{$i}.com", range(1, 11))).' -all', $many)->faults[0]);
        $this->assertStringContainsString('circle', $this->spf('v=spf1 include:one.com -all', ['TXT one.com' => 'v=spf1 include:acme.com -all'])->faults[0]);
        $this->assertStringContainsString('without an SPF line', $this->spf('v=spf1 include:gone.com -all')->faults[0]);
        $this->assertStringContainsString('not a word of SPF', $this->spf('v=spf1 ipv4:1.2.3.4 -all')->faults[0]);
        $this->assertStringContainsString('not a valid address', $this->spf('v=spf1 ip4:1.2.3.400 -all')->faults[0]);
        $this->assertStringContainsString('nobody reads it', $this->spf('v=spf1 -all ip4:1.2.3.4')->faults[0]);
        $this->assertStringContainsString('More than two', $this->spf('v=spf1 a:x.gone.com a:y.gone.com a:z.gone.com -all')->faults[0]);
        $this->assertSame([], $this->spf('v=spf1 exists:%{i}._spf.acme.com include:%{d}.one.com ip6:2001:db8::/32 exp=why.acme.com -all')->faults);

        $this->dns(['TXT acme.com' => ['v=spf1 -all', 'v=spf1 ~all', 'v=spf10 x']]);
        $this->assertStringContainsString('2 SPF lines', (new Spf(new Dns, 'acme.com'))->faults[0]);
    }

    public function test_dmarc_follows_the_new_standard(): void
    {
        $own = $this->dmarc('acme.com', ['TXT _dmarc.acme.com' => 'v=DMARC1; p=reject; sp=quarantine; np=none']);
        $this->assertSame(['reject', 'quarantine', 'none'], [$own->policy(), $own->below(true), $own->below()]);

        // The line of the company counts for a name below it, with the rule for names below.
        $from = $this->dmarc('shop.eu.acme.com', ['TXT _dmarc.acme.com' => 'v=DMARC1; p=reject; sp=none', 'TXT _dmarc.com' => 'v=DMARC1; p=reject; psd=y']);
        $this->assertSame(['none', 'acme.com', 'acme.com'], [$from->policy(), $from->from, $from->organization]);

        // The ending of the domain can have a line for everybody without one.
        $end = $this->dmarc('acme.bank', ['TXT _dmarc.bank' => 'v=DMARC1; p=reject; sp=quarantine; psd=y']);
        $this->assertSame(['quarantine', 'bank', 'acme.bank'], [$end->policy(), $end->from, $end->organization]);

        $this->assertSame('acme.com', $this->dmarc('a.acme.com', ['TXT _dmarc.a.acme.com' => 'v=DMARC1; p=none', 'TXT _dmarc.acme.com' => 'v=DMARC1; p=none; psd=n'])->organization);
        $this->assertSame('quarantine', $this->dmarc('acme.com', ['TXT _dmarc.acme.com' => 'v=DMARC1; p=reject; t=y'])->policy());
        $this->assertSame('none', $this->dmarc('acme.com', ['TXT _dmarc.acme.com' => 'v=DMARC1; p=quarantine; t=y'])->policy());

        // Two lines count as none, and so does a wrong one without a report address.
        $this->assertNull($this->dmarc('acme.com', ['TXT _dmarc.acme.com' => ['v=DMARC1; p=reject', 'v=DMARC1; p=none']])->policy());
        $this->assertNull($this->dmarc('acme.com', ['TXT _dmarc.acme.com' => 'v=DMARC1; p=block'])->policy());
        $this->assertSame('none', $this->dmarc('acme.com', ['TXT _dmarc.acme.com' => 'v=DMARC1; p=block; rua=mailto:a@acme.com'])->policy());
        $this->assertNull($this->dmarc('acme.com', ['TXT _dmarc.acme.com' => 'v=dmarc1; p=reject'])->policy());

        $this->assertSame('_dmarc.acme.com.acme.com', $this->dmarc('acme.com', ['TXT _dmarc.acme.com.acme.com' => 'v=DMARC1; p=reject'])->lost);
        $this->assertCount(8, Dmarc::walk('a.b.c.d.e.f.g.h.i.j.mail.example.com'));
        $this->assertSame('g.h.i.j.mail.example.com', Dmarc::walk('a.b.c.d.e.f.g.h.i.j.mail.example.com')[1]);
    }

    public function test_reports_to_another_company_need_its_yes(): void
    {
        $line = ['TXT _dmarc.acme.com' => 'v=DMARC1; p=none; rua=mailto:a@mail.acme.com,mailto:b@yes.net!10m, mailto:c@no.net'];
        $this->assertSame(['no.net'], $this->dmarc('acme.com', $line + ['TXT acme.com._report._dmarc.yes.net' => 'v=DMARC1;'])->refused());
    }

    public function test_dkim_says_only_what_dns_can_prove(): void
    {
        $look = function (array $lines) {
            $this->dns($lines + ['TXT acme.com' => 'x']);

            return new Dkim(new Dns, 'acme.com', ['google', 's1']);
        };
        $good = $look(['TXT google._domainkey.acme.com' => 'v=DKIM1; p='.self::KEY_2048, 'TXT s1._domainkey.acme.com' => 'k=rsa; p='.self::KEY_1024]);
        $this->assertSame(['yes', 2048, 'good', 1024, 'short'], [$good->found, $good->keys['google']['bits'], $good->keys['google']['state'], $good->keys['s1']['bits'], $good->keys['s1']['state']]);

        $this->assertSame('no', $look([])->found);
        $this->assertSame('some', $look(['TXT secret77._domainkey.acme.com' => 'v=DKIM1; p='.self::KEY_2048])->found);
        $half = $look(['CNAME s1._domainkey.acme.com' => 's1.gone.net']);
        $this->assertTrue($half->hurt());
        $this->assertSame('nowhere', $half->keys['s1']['state']);
        $this->assertSame(['weak', 'off', 'bad'], [Dkim::read('p='.self::KEY_768)['state'], Dkim::read('v=DKIM1; p=')['state'], Dkim::read('p=abc')['state']]);
    }

    public function test_the_second_dns_service_helps_and_long_texts_are_put_together(): void
    {
        $this->dns(['TXT acme.com' => '"v=spf1 ip4:1.2.3.4 " "ip4:1.2.3.5 -all"'], google: false);
        $this->assertSame(['v=spf1 ip4:1.2.3.4 ip4:1.2.3.5 -all'], (new Dns)->ask('acme.com')['data']);
    }

    public function test_the_answer_and_the_next_line_fit_the_domain(): void
    {
        $run = function (array $lines, string $domain = 'acme.com') {
            $this->dns($lines);

            return MailCheck::run($domain);
        };

        $first = $run(self::FINE);
        $this->assertSame(['open', 'dmarc', '_dmarc', 'v=DMARC1; p=none; rua=mailto:dmarc@acme.com'], [$first['verdict']['state'], $first['steps'][0]['key'], $first['steps'][0]['host'], $first['steps'][0]['value']]);
        $this->assertSame(['Cloudflare', ['Google Workspace'], ['good', 'bad']], [$first['host'], $first['senders'], array_column($first['ready'], 2)]);

        $watch = $run(self::FINE + ['TXT _dmarc.acme.com' => 'v=DMARC1; p=none; pct=50; rua=mailto:x@acme.com; adkim=s']);
        $this->assertSame('v=DMARC1; p=quarantine; rua=mailto:x@acme.com; adkim=s', $watch['steps'][0]['value']);
        $this->assertSame(['good', 'good'], array_column($watch['ready'], 2));

        $gap = $run(self::FINE + ['TXT _dmarc.acme.com' => 'v=DMARC1; p=reject; sp=none; rua=mailto:x@acme.com']);
        $this->assertSame(['half', ['refused', 'inbox'], 'v=DMARC1; p=reject; rua=mailto:x@acme.com'], [$gap['verdict']['state'], $gap['verdict']['lanes'], $gap['steps'][0]['value']]);

        $safe = $run(self::FINE + ['TXT _dmarc.acme.com' => 'v=DMARC1; p=reject; rua=mailto:x@acme.com']);
        $this->assertSame(['safe', [], 6], [$safe['verdict']['state'], $safe['steps'], $safe['good']]);

        // The strictest DMARC does not help when SPF lets everybody in.
        $open = $run(['TXT acme.com' => 'v=spf1 include:_spf.google.com +all', 'TXT _dmarc.acme.com' => 'v=DMARC1; p=reject; rua=mailto:x@acme.com'] + self::FINE);
        $this->assertSame(['open', 'v=spf1 include:_spf.google.com ~all'], [$open['verdict']['state'], $open['steps'][0]['value']]);

        $two = $run(['TXT acme.com' => ['v=spf1 include:_spf.google.com ~all', 'v=spf1 ip4:1.2.3.4 -all']] + self::FINE);
        $this->assertSame('v=spf1 include:_spf.google.com ip4:1.2.3.4 ~all', $two['steps'][0]['value']);

        // No email from here: the strictest lines at once.
        $quiet = $run(['A acme.com' => '1.2.3.4', 'NS acme.com' => 'ns1.acme.com.']);
        $this->assertTrue($quiet['quiet']);
        $this->assertSame(['v=DMARC1; p=reject', 'v=spf1 -all'], array_column($quiet['steps'], 'value'));

        // A name below the company: the line goes to the company.
        $this->assertSame(['acme.com', '_dmarc'], [($below = $run(self::FINE + ['TXT mail.acme.com' => 'v=spf1 ip4:1.2.3.4 ~all', 'MX mail.acme.com' => '1 smtp.google.com.'], 'mail.acme.com'))['zone'], collect($below['steps'])->firstWhere('key', 'dmarc')['host']]);
        $this->assertSame('missing', $run(self::FINE, 'nobody.net')['error']);
    }

    public function test_the_check_answers_over_the_page_and_never_trusts_dns_texts(): void
    {
        $this->dns(['TXT acme.com' => 'v=spf1 <script>alert(1)</script> -all', 'TXT _dmarc.acme.com' => 'v=DMARC1; p=<img src=x>'] + self::FINE);
        $html = $this->postJson('/email-domain-check', ['domain' => 'https://Acme.com/x'])->assertOk()->assertHeader('X-Robots-Tag', 'noindex')
            ->assertSee('Yes. Strangers can use your name.')->assertSee('&lt;script&gt;', false)->getContent();
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<img', $html);

        $this->postJson('/email-domain-check', ['domain' => 'localhost'])->assertStatus(422)->assertJsonPath('message', 'This does not look like a domain. Please type it like example.com.');
        $this->postJson('/email-domain-check', ['domain' => ['a']])->assertStatus(422);
        $this->postJson('/email-domain-check', ['domain' => 'acme.com', 'selector' => '../x'])->assertOk();
    }

    public function test_no_dns_answer_is_never_shown_as_a_fault_of_the_domain(): void
    {
        Http::fake(['*' => Http::response('no', 500)]);
        $this->postJson('/email-domain-check', ['domain' => 'acme.com'])->assertOk()->assertSee('No answer from this domain')->assertDontSee('Strangers');
    }

    public function test_the_page_is_ready_for_visitors_and_search_engines(): void
    {
        $html = $this->get('/email-domain-check')->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('mailcheck').'"', false)->assertSee('"SecurityApplication"', false)->assertSee('Can Somebody Send')
            ->assertSee('https://www.rfc-editor.org/rfc/rfc9989.html', false)->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('/<title>(.*?)<\/title>/', $html, $title);
        $this->assertLessThanOrEqual(60, mb_strlen(html_entity_decode($title[1])));
        foreach (['/services/postal-smtp', '/services/email-outreach', '/sitemap'] as $page) {
            $this->get($page)->assertSee('href="'.route('mailcheck').'"', false);
        }
        $this->get('/sitemap.xml')->assertSee('<loc>'.route('mailcheck').'</loc>', false);
        $this->get('/privacy-policy')->assertSee('free email check');
    }
}
