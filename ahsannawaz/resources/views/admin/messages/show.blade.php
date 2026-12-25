@extends('admin.layout')

@section('title', 'Message')
@section('heading', 'Message')
@section('crumb', 'From '.$message->name)

@section('actions')
    <a href="{{ route('admin.messages.index') }}" class="btn btn-ghost">All messages</a>
@endsection

@section('content')
<article class="card ash-letter">
    <header>
        <span class="who">{{ Str::upper(Str::substr($message->name, 0, 1)) }}</span>
        <div><h2>{{ $message->subject }}</h2><p>{{ $message->name }} · <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p></div>
        <time>{{ $message->created_at->setTimezone(config('stats.timezone'))->format('j M Y, g:i A') }}</time>
    </header>
    @if ($message->budget)<p class="ash-chip big">Budget: {{ $message->budget }}</p>@endif
    <div class="body">{!! nl2br(e($message->message)) !!}</div>
    <footer>
        <a class="btn btn-primary" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}"><x-ai n="reply"/> Reply by email</a>
        <form method="POST" action="{{ route('admin.messages.unread', $message) }}">
            @csrf
            <button class="btn btn-ghost">Mark as unread</button>
        </form>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete the message of <b>{{ $message->name }}</b>? This cannot be undone.">
            @csrf @method('DELETE')
            <button class="btn btn-danger"><x-ai n="trash"/> Delete</button>
        </form>
    </footer>
</article>
@endsection
