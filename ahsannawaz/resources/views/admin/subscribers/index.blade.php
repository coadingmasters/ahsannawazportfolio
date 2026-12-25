@extends('admin.layout')
@section('title', 'Newsletter')
@section('heading', 'Newsletter')
@section('crumb', $active.' '.Str::plural('person', $active).' want your emails')
@section('actions')
    @if ($active)<a href="{{ route('admin.subscribers.export') }}" class="btn btn-primary btn-sm">Download the list</a>@endif
@endsection

@section('content')
<div class="card">
    @if ($subscribers->isEmpty())
        <div class="empty">
            <div class="e-ico">✉</div>
            <p>Nobody has joined yet. The form is on the blog.</p>
        </div>
    @else
        <p style="font-size:.82rem;color:var(--muted);margin-bottom:1rem">This site keeps the addresses, it does not send the emails. Download the list and use it in your email tool. Put each person’s unsubscribe link in the email.</p>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Email</th><th>Joined</th><th>State</th><th></th></tr></thead>
                <tbody>
                @foreach ($subscribers as $person)
                    <tr>
                        <td style="font-weight:600">{{ $person->email }}</td>
                        <td>{{ $person->created_at->format('M j, Y') }}</td>
                        <td><span class="cat-tag">{{ $person->left_at ? 'Left the list' : 'On the list' }}</span></td>
                        <td style="text-align:right">
                            <form method="POST" action="{{ route('admin.subscribers.destroy', $person) }}" data-confirm="Delete <b>{{ $person->email }}</b>?">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $subscribers->links() }}
    @endif
</div>
@endsection
