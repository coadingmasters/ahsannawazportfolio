<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\Setting;
use App\Support\Booking;
use App\Support\Newsletter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The booked calls and the hours in which people can book. */
class MeetingController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('show'), ['past', 'cancelled'], true) ? $request->query('show') : 'coming';
        $list = match ($tab) {
            'coming' => Meeting::coming()->orderBy('starts_at'),
            'past' => Meeting::booked()->where('starts_at', '<=', now()->subHour())->latest('starts_at'),
            'cancelled' => Meeting::whereNotNull('cancelled_by')->latest('updated_at'),
        };
        $calls = $list->paginate(20)->withQueryString();
        // Shown now, so the number in the menu goes away with the next page.
        Meeting::whereIn('id', $calls->where('is_seen', false)->pluck('id'))->toBase()->update(['is_seen' => true]);

        return view('admin.meetings.index', [
            'tab' => $tab,
            'calls' => $calls,
            'count' => [
                'coming' => Meeting::coming()->count(),
                'past' => Meeting::booked()->where('starts_at', '<=', now()->subHour())->count(),
                'cancelled' => Meeting::whereNotNull('cancelled_by')->count(),
            ],
            'next' => Meeting::coming()->orderBy('starts_at')->first(),
            'set' => Booking::settings(),
            'open' => Booking::free()->count(),
            'mail' => Newsletter::ready(),
        ]);
    }

    public function note(Request $request, Meeting $meeting)
    {
        $data = $request->validate(['admin_note' => 'nullable|string|max:5000']);
        Meeting::whereKey($meeting->id)->toBase()->update($data);

        return back()->with('success', 'Your note is saved.');
    }

    public function move(Request $request, Meeting $meeting)
    {
        $data = $request->validateWithBag("call{$meeting->id}", ['when' => 'required|date_format:Y-m-d\TH:i'], ['when.*' => 'Please choose a day and a time.']);
        $at = Carbon::createFromFormat('Y-m-d\TH:i', $data['when'], config('booking.zone'));

        if ($meeting->cancelled_by || $at->isPast() || ! Booking::take($meeting, $at->startOfMinute()->getTimestamp(), true)) {
            return back()->withInput()->with('error', $at->isPast() ? 'This time is already over. Please choose a later one.' : 'You have another call at this time. Please choose another one.');
        }
        Booking::tell($meeting, 'moved', 'owner');

        return back()->with('success', 'The call is moved. '.$this->told($meeting));
    }

    public function cancel(Request $request, Meeting $meeting)
    {
        $data = $request->validate(['say' => 'nullable|string|max:1000']);
        if (! $meeting->cancelled_by) {
            $meeting->update(['cancelled_by' => 'owner', 'is_seen' => true]);
            Booking::tell($meeting, 'cancelled', 'owner', $data['say'] ?? null);
        }

        return back()->with('success', 'The call is cancelled. '.$this->told($meeting));
    }

    public function destroy(Meeting $meeting)
    {
        abort_if($meeting->is_open, 422, 'Cancel the call first.');
        $meeting->delete();

        return back()->with('success', 'The call is deleted.');
    }

    public function settings(Request $request)
    {
        $data = $request->validateWithBag('hours', [
            'on' => 'boolean',
            'open' => 'array', 'open.*' => 'boolean',
            'from.*' => 'required|date_format:H:i', 'to.*' => 'required|date_format:H:i',
            'minutes' => ['required', 'integer', Rule::in(config('booking.lengths'))],
            'gap' => 'required|integer|min:0|max:120',
            'notice' => 'required|integer|min:1|max:168',
            'ahead' => 'required|integer|min:3|max:90',
            'off' => 'nullable|string|max:3000',
            'link' => 'nullable|url:https|max:300',
            'notify' => 'nullable|email|max:150',
        ], ['link.url' => 'The link must start with https://']);

        $days = [];
        foreach (range(1, 7) as $day) {
            if (! empty($data['open'][$day])) {
                $days[$day] = [$data['from'][$day], $data['to'][$day]];
            }
        }
        $off = collect(preg_split('/[\s,]+/', (string) ($data['off'] ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($d) => Carbon::canBeCreatedFromFormat($d, 'Y-m-d') && $d >= now(config('booking.zone'))->toDateString())->unique()->sort()->values()->all();

        Setting::put(Booking::KEY, json_encode([
            'on' => (bool) ($data['on'] ?? false), 'days' => $days, 'off' => $off, 'link' => $data['link'] ?? '', 'notify' => $data['notify'] ?? '',
        ] + array_map('intval', $request->only(['minutes', 'gap', 'notice', 'ahead']))));

        return back()->with('success', 'Your hours are saved. The booking page shows them now.');
    }

    private function told(Meeting $m): string
    {
        return Newsletter::ready() ? "{$m->first_name} gets an email." : "No mailbox is saved, so please tell {$m->first_name} yourself: {$m->email}";
    }
}
