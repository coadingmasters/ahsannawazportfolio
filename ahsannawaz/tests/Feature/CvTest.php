<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CvTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_the_standard_cv_can_be_downloaded(): void
    {
        // The first screen, the menu and the footer.
        foreach (['/' => 3, '/about' => 4, '/contact' => 3, '/projects' => 2, '/faq' => 2] as $page => $times) {
            $this->assertSame($times, substr_count($this->get($page)->getContent(), 'href="'.route('cv.download').'"'), $page);
        }

        $response = $this->get('/cv')->assertOk()->assertDownload('Ahsan-Nawaz-CV.pdf');
        $this->assertStringStartsWith('%PDF', $response->getFile()->getContent());
    }

    public function test_an_uploaded_cv_replaces_the_standard_one_until_it_is_removed(): void
    {
        $this->actingAs(User::query()->firstOrFail());

        $this->post(route('admin.settings.cv.upload'), [
            'cv' => UploadedFile::fake()->create('New-CV.pdf', 20, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->get('/cv')->assertDownload('New-CV.pdf');

        $this->delete(route('admin.settings.cv.delete'));
        $this->get('/cv')->assertDownload('Ahsan-Nawaz-CV.pdf');
    }
}
