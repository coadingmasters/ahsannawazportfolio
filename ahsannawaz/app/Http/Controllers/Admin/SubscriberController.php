<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function index()
    {
        return view('admin.subscribers.index', [
            'subscribers' => Subscriber::latest()->paginate(30),
            'active' => Subscriber::whereNull('left_at')->count(),
        ]);
    }

    /** Everyone who wants the emails, with the personal link to leave the list. */
    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'joined', 'unsubscribe_link'], escape: '');
            foreach (Subscriber::whereNull('left_at')->oldest()->lazy() as $person) {
                // A leading = + - @ would run as a formula in Excel.
                $email = preg_match('/^[=+\-@]/', $person->email) ? "'{$person->email}" : $person->email;
                fputcsv($out, [$email, $person->created_at->toDateString(), route('newsletter.leave', $person->token)], escape: '');
            }
            fclose($out);
        }, 'newsletter-'.now()->toDateString().'.csv', ['Content-Type' => 'text/csv']);
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Address deleted.');
    }
}
