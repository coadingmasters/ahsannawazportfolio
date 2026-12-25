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
        $this->get('/')->assertSee(route('cv.download'));
        $this->get('/about')->assertSee(route('cv.download'));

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
