<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TestimonialsTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $more = []): array
    {
        return $more + ['name' => 'Test Person', 'role' => 'Owner', 'quote' => 'Sample <b>words</b>', 'rating' => 4, 'source' => 'facebook', 'project' => 'Sample shop', 'link' => 'https://example.com/review', 'is_active' => 1];
    }

    public function test_visitors_see_no_section_without_a_real_review(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="testimonials"', false)->assertDontSee('Client Name');
        $this->actingAs(User::factory()->create())->get('/')->assertOk()->assertSee('Only you see this sample');
    }

    public function test_a_review_from_the_admin_area_shows_on_the_homepage(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/admin/testimonials', $this->form(['avatar' => UploadedFile::fake()->image('a.jpg', 80, 80)]))->assertRedirect('/admin/testimonials')->assertSessionHasNoErrors();
        $one = Testimonial::first();
        Storage::disk('public')->assertExists($one->avatar);
        $this->get('/admin/testimonials')->assertOk()->assertSee('Test Person');
        $this->get("/admin/testimonials/{$one->id}/edit")->assertOk()->assertSee('Save Review');

        auth()->logout();
        $this->get('/')->assertSee('Sample &lt;b&gt;words', false)->assertSee('Read on Facebook')->assertSee('4 out of 5 stars')->assertSee('Verified')->assertSee('https://example.com/review')->assertDontSee('Only you see');

        $this->actingAs(User::factory()->create());
        $photo = $one->avatar;
        $this->put("/admin/testimonials/{$one->id}", $this->form(['link' => '', 'no_photo' => 1]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($photo);
        $this->get('/')->assertDontSee('Verified')->assertDontSee('Read on Facebook');

        $this->post("/admin/testimonials/{$one->id}/toggle")->assertJson(['is_active' => false]);
        auth()->logout();
        $this->get('/')->assertDontSee('Test Person');
    }

    public function test_the_order_and_wrong_input(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['One A', 'Two B', 'Three C'] as $name) {
            $this->post('/admin/testimonials', $this->form(['name' => $name]));
        }
        [$a, $b, $c] = Testimonial::ordered()->pluck('id')->all();
        $this->postJson('/admin/testimonials/order', ['ids' => [$c, $a, $b]])->assertOk();
        $this->assertSame(['Three C', 'One A', 'Two B'], Testimonial::ordered()->pluck('name')->all());

        $this->post('/admin/testimonials', $this->form(['link' => 'javascript:alert(1)', 'rating' => 9, 'source' => 'x']))->assertSessionHasErrors(['link', 'rating', 'source']);
        $this->get('/admin/testimonials?source=facebook&state=hidden')->assertOk()->assertSee('No review fits');
        $this->delete("/admin/testimonials/{$a}")->assertRedirect('/admin/testimonials');
        $this->assertSame(2, Testimonial::count());
    }
}
