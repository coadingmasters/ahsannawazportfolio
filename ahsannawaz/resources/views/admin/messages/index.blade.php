@extends('admin.layout')

@section('title', 'Messages')
@section('heading', 'Messages')
@section('crumb', $unread ? $unread.' unread '.Str::plural('message', $unread).' from your contact form' : 'Everything from your contact form is read')

@section('content')
<div class="card">
    @if ($messages->isEmpty())
        <div class="empty">
            <div class="e-ico"><x-ai n="mailo"/></div>
            <p>No messages yet. When someone writes in your contact form, it shows here.</p>
        </div>
    @else
        <ul class="ash-mails">
            @foreach ($messages as $mail)
                <li class="{{ $mail->is_read ? '' : 'new' }}">
                    <a href="{{ route('admin.messages.show', $mail) }}">
                        <span class="who">{{ Str::upper(Str::substr($mail->name, 0, 1)) }}</span>
                        <span class="txt"><b>{{ $mail->name }}</b><strong>{{ $mail->subject }}</strong><small>{{ Str::limit(Str::squish($mail->message), 140) }}</small></span>
                        <time datetime="{{ $mail->created_at->toIso8601String() }}">{{ $mail->created_at->diffForHumans(['short' => true]) }}</time>
                    </a>
                    <form method="POST" action="{{ route('admin.messages.destroy', $mail) }}" data-confirm="Delete the message of <b>{{ $mail->name }}</b>? This cannot be undone.">
                        @csrf @method('DELETE')
                        <button class="ash-del" aria-label="Delete the message of {{ $mail->name }}"><x-ai n="trash"/></button>
                    </form>
                </li>
            @endforeach
        </ul>
        {{ $messages->links('admin.partials.pages') }}
    @endif
</div>
@endsection
