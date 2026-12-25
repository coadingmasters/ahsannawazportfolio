<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    private function details(array $change = []): array
    {
        return array_merge([
            'name' => 'Test Person',
            'email' => 'person@example.com',
            'project' => 'saas',
            'timeline' => '1 to 3 months',
            'message' => 'I would like to talk about a new system.',
        ], $change);
    }

    public function test_a_message_is_saved_with_its_project_and_timeline(): void
    {
        $this->from('/contact')->post('/contact', $this->details())
            ->assertRedirect('/contact#contact')
            ->assertSessionHas('contact_success');

        $saved = ContactMessage::sole();
        $this->assertSame('SaaS MVP project', $saved->subject);
        $this->assertSame('person@example.com', $saved->email);
        $this->assertSame("Timeline: 1 to 3 months\n\nI would like to talk about a new system.", $saved->message);
    }

    public function test_the_timeline_may_be_left_empty(): void
    {
        $this->post('/contact', $this->details(['timeline' => '']))->assertSessionHasNoErrors();

        $this->assertSame('I would like to talk about a new system.', ContactMessage::sole()->message);
    }

    public function test_wrong_details_are_refused(): void
    {
        $this->from('/contact')->post('/contact', $this->details(['email' => 'nope', 'message' => 'short', 'project' => 'other']))
            ->assertRedirect('/contact#contact')
            ->assertSessionHasErrors(['email', 'message', 'project']);
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_the_form_shows_what_went_wrong_and_keeps_the_answers(): void
    {
        $this->from('/contact')->followingRedirects()->post('/contact', $this->details(['message' => 'short']))
            ->assertOk()
            ->assertSee('value="Test Person"', false)
            ->assertSee('Please add a little more detail');
    }

    public function test_bots_that_fill_the_hidden_field_are_not_saved(): void
    {
        $this->post('/contact', $this->details(['website' => 'http://spam.example']))->assertSessionHas('contact_success');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_a_service_link_ticks_the_matching_project(): void
    {
        foreach (['api' => 'api', 'laravel' => 'crm', 'performance' => 'fix', 'unknown' => 'crm'] as $service => $project) {
            $html = $this->get("/contact?service={$service}")->assertOk()->getContent();
            $this->assertMatchesRegularExpression("/value=\"{$project}\"\\s+checked/", $html);
        }
    }
}
