{{-- "+24.6% vs last 7 days", or a friendly line when there is nothing to compare with yet. --}}
@props(['value', 'against'])
@if ($value === null)
    <span class="soft">No earlier data yet</span>
@else
    <strong class="{{ $value < 0 ? 'down' : '' }}"><x-ai n="star"/> {{ $value > 0 ? '+' : '' }}{{ $value }}%</strong>
    <span class="soft">vs {{ $against }}</span>
@endif
