<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Contracts\View\View;

/** The detail pages of the packages and the services. Their content is in config/details.php. */
class DetailController extends Controller
{
    public function package(string $key): View
    {
        $pack = config('packages.packages')[$key] ?? abort(404);

        return $this->page('packages', $key, $pack['name'], ['time' => $pack['time'], 'price' => $key]);
    }

    public function service(string $key): View
    {
        return $this->page('services', $key, config('details.services')[$key]['name'] ?? abort(404));
    }

    private function page(string $kind, string $key, string $name, array $more = []): View
    {
        $detail = $more + config("details.{$kind}")[$key];

        return view('detail', [
            'kind' => $kind,
            'key' => $key,
            'name' => $name,
            'detail' => $detail,
            'work' => Project::showcase()->first(fn ($p) => $p->key_name === $detail['work']) ?? Project::showcase()->first(),
            'reading' => Post::published()->latestFirst()->get()->filter(fn ($post) => in_array($detail['topic'], $post->topics))->take(3)->values(),
        ]);
    }
}
