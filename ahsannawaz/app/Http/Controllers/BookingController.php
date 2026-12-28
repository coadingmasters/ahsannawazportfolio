<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Support\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

/** The free calls: choose a time, the ticket with the details, move and cancel. */
class BookingController extends Controller
{
    private const TAKEN = 'Somebody just took this time. Please choose another one.';

    public function show()
    {
        return view('book', ['times' => Booking::free(), 'set' => Booking::settings(), 'meeting' => null]);
    }

    /** The free times again, for a page that was open for a while. */
    public function times(Request $request)
    {
        $own = $request->filled('call') ? Meeting::where('token', (string) $request->query('call'))->first() : null;

        return response()->json(Booking::free($own))->header('Cache-Control', 'no-store');
    }

    public function store(Request $request): JsonResponse
    {
        // People never see this field, bots fill it in.
        if ($request->filled('website')) {
            return response()->json(['url' => route('book')]);
        }

        $key = 'booking:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 6)) {
            return $this->no('You tried this several times already. Please try again in an hour, or write to me.', 429);
        }

        $data = $request->validate([
            'topic' => ['required', Rule::in(array_keys(config('booking.topics')))],
            'start' => 'required|integer',
            'zone' => ['required', Rule::in(timezone_identifiers_list(\DateTimeZone::ALL_WITH_BC))],
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'note' => 'nullable|string|max:2000',
        ], [
            'topic.*' => 'Please choose what the call is about.',
            'start.*' => 'Please choose a time.',
            'zone.*' => 'Please choose your time zone.',
            'name.required' => 'Please tell me your name.',
            'email.*' => 'Please check your email address.',
        ]);
        RateLimiter::hit($key, 3600);

        if (Meeting::coming()->where('email', $data['email'])->count() >= 2) {
            return $this->no('You already have two calls with me. You can change them with the button in your email.');
        }

        $meeting = new Meeting(collect($data)->except('start')->all());
        if (! Booking::take($meeting, (int) $data['start'])) {
            return $this->no(self::TAKEN, 409);
        }
        Booking::tell($meeting, 'booked');
        $request->session()->flash('fresh', 'booked');

        return response()->json(['url' => route('call', $meeting)]);
    }

    /** The ticket. */
    public function ticket(Meeting $meeting)
    {
        return view('call', ['call' => $meeting, 'link' => Booking::settings()['link'], 'fresh' => session('fresh')]);
    }

    public function calendar(Meeting $meeting)
    {
        abort_if((bool) $meeting->cancelled_by, 404);

        return response(Booking::ics($meeting))->withHeaders(['Content-Type' => 'text/calendar; charset=utf-8', 'Content-Disposition' => 'attachment; filename="call-ahsan-nawaz.ics"']);
    }

    public function change(Meeting $meeting)
    {
        if (! $meeting->is_open) {
            return redirect()->route('call', $meeting);
        }

        return view('book', ['times' => Booking::free($meeting), 'set' => Booking::settings(), 'meeting' => $meeting]);
    }

    public function move(Request $request, Meeting $meeting): JsonResponse
    {
        $data = $request->validate(['start' => 'required|integer', 'zone' => ['required', Rule::in(timezone_identifiers_list(\DateTimeZone::ALL_WITH_BC))]]);

        if (! $meeting->is_open || $meeting->moves >= 5) {
            return $this->no('This call cannot be moved any more. Please write to me.');
        }
        $meeting->fill(['zone' => $data['zone'], 'moves' => $meeting->moves + 1, 'is_seen' => false]);
        if (! Booking::take($meeting, (int) $data['start'])) {
            return $this->no(self::TAKEN, 409);
        }
        Booking::tell($meeting, 'moved');
        $request->session()->flash('fresh', 'moved');

        return response()->json(['url' => route('call', $meeting)]);
    }

    public function cancel(Meeting $meeting)
    {
        if ($meeting->is_open) {
            $meeting->update(['cancelled_by' => 'visitor', 'is_seen' => false]);
            Booking::tell($meeting, 'cancelled');
        }

        return redirect()->route('call', $meeting);
    }

    private function no(string $why, int $code = 422): JsonResponse
    {
        return response()->json(['message' => $why, 'errors' => $code === 409 ? ['start' => [$why]] : []], $code);
    }
}
