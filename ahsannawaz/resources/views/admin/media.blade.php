@extends('admin.layout')

@section('title', 'Media')
@section('heading', 'Media')
@section('crumb', $files->count().' uploaded '.Str::plural('picture', $files->count()))

@section('content')
<div class="card">
    @if ($files->isEmpty())
        <div class="empty">
            <div class="e-ico"><x-ai n="image"/></div>
            <p>No pictures yet. The pictures that you add to projects, articles and testimonials show here.</p>
        </div>
    @else
        <ul class="ash-media">
            @foreach ($files as $file)
                <li>
                    <a href="{{ $file['url'] }}" target="_blank" rel="noopener"><img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" loading="lazy"></a>
                    <p><b>{{ Str::headline(Str::before($file['folder'], '/')) }}</b><small>{{ Number::fileSize($file['size']) }} · {{ \Illuminate\Support\Carbon::createFromTimestamp($file['at'])->format('j M Y') }}</small></p>
                    <button type="button" data-copy="{{ $file['url'] }}" aria-label="Copy the address of this picture"><x-ai n="copy"/></button>
                </li>
            @endforeach
        </ul>
        <p class="hint">To change or remove a picture, open its project, article or testimonial.</p>
    @endif
</div>
@endsection
