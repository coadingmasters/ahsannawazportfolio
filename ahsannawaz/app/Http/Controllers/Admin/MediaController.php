<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

/** Every picture that was uploaded in the admin area. */
class MediaController extends Controller
{
    public function index()
    {
        $disk = Storage::disk('public');

        return view('admin.media', [
            'files' => collect($disk->allFiles())
                ->filter(fn ($path) => preg_match('/\.(jpe?g|png|webp|gif|svg|avif)$/i', $path))
                ->map(fn ($path) => ['name' => basename($path), 'folder' => dirname($path), 'url' => asset('storage/'.$path), 'size' => $disk->size($path), 'at' => $disk->lastModified($path)])
                ->sortByDesc('at')->values(),
        ]);
    }
}
