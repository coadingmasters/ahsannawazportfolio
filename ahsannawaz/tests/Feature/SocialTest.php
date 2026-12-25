<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Social;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_button_and_the_profiles_are_on_the_pages(): void
    {
        foreach (['/', '/contact', '/blog', '/faq'] as $page) {
            $this->get($page)->assertOk()->assertSee(['class="wa-float"', 'wa.me/923140525292', 'upwork.com/freelancers/~0157f7180b2ff7fb19', 'fiverr.com/ahsanlaravels'], false);
        }
        $this->get('/projects/'.($project = \App\Models\Project::showcase()->first())->slug)->assertSee(rawurlencode('I am looking at "'.$project->title.'"'), false);
        $this->get('/admin/login')->assertDontSee('class="wa-float"', false);
    }

    public function test_a_computer_sees_the_chat_page_of_this_site_first(): void
    {
        $this->get('/')->assertSee('data-talk="'.route('chat').'"', false);
        $this->get('/whatsapp')->assertOk()->assertSee(['data-chat="923140525292"', 'web.whatsapp.com/send?phone=923140525292', 'noindex, follow'], false)->assertDontSee('class="wa-float"', false);

        $project = \App\Models\Project::showcase()->first();
        $this->get('/projects/'.$project->slug)->assertSee('data-talk="'.route('chat', ['project' => $project->slug]).'"', false);
        $this->get('/whatsapp?project='.$project->slug)->assertSee('I am looking at "'.$project->title.'"');
        // Nobody can put own words into the message with a link.
        $this->get('/whatsapp?project=<b>x</b>&text=evil')->assertOk()->assertDontSee('I am looking at')->assertDontSee('evil');
        $this->get('/whatsapp?post[]=x')->assertOk();

        \App\Models\Setting::put(Social::KEY, json_encode(['whatsapp' => '']));
        $this->get('/whatsapp')->assertRedirect('/contact');
    }

    public function test_numbers_are_written_as_whatsapp_wants_them(): void
    {
        foreach (['0314 0525292', '+92 314 052-5292', '00923140525292', '923140525292'] as $number) {
            $this->assertSame('923140525292', Social::number($number));
        }
    }

    public function test_the_owner_can_change_them(): void
    {
        $form = ['whatsapp' => '0300 1234567', 'whatsapp_on' => 1, 'whatsapp_label' => 'Write <b>me</b>', 'whatsapp_message' => 'Hello', 'linkedin' => '', 'github' => 'https://github.com/x', 'upwork' => '', 'fiverr' => '', 'facebook' => ''];
        $this->post('/admin/settings/social', $form)->assertRedirect('/admin/login');
        $this->actingAs(User::firstOrFail());
        $this->get('/admin/settings')->assertOk()->assertSee('+92 314 0525292');
        $this->post('/admin/settings/social', ['whatsapp' => '12'] + $form)->assertSessionHasErrors('whatsapp');
        $this->post('/admin/settings/social', ['github' => 'javascript:alert(1)'] + $form)->assertSessionHasErrors('github');
        $this->post('/admin/settings/social', $form)->assertSessionHasNoErrors();
        $this->get('/')->assertSee(['wa.me/923001234567', 'Write &lt;b&gt;me', '+92 300 1234567', 'text=Hello"'], false)->assertDontSee('fiverr.com')->assertDontSee('linkedin.com');
        $this->get('/contact')->assertOk()->assertDontSee('Connect on LinkedIn');

        $this->post('/admin/settings/social', ['whatsapp_on' => 0] + $form);
        $this->get('/')->assertDontSee('class="wa-float"', false)->assertSee('wa.me/923001234567');
        $this->post('/admin/settings/social', ['whatsapp' => ''] + $form);
        $this->get('/contact')->assertDontSee('wa.me');
    }
}
