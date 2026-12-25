<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Subscriber;
use App\Support\Newsletter;
use App\Support\PostHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Throwable;

class CampaignController extends Controller
{
    public function store(Request $request)
    {
        return $this->save($request, new Campaign);
    }

    public function update(Request $request, Campaign $campaign)
    {
        abort_unless($campaign->open, 409, 'This email was sent already.');

        return $this->save($request, $campaign);
    }

    /** One form, five buttons: save, test, plan, send to all, or save an automatic email. */
    private function save(Request $request, Campaign $campaign)
    {
        $go = $request->input('go', 'draft');
        $data = $request->validate([
            'subject' => 'required|string|max:150',
            'preview' => 'nullable|string|max:200',
            'body' => 'required|string|max:60000',
            'post_id' => 'nullable|integer|exists:posts,id',
            'send_at' => [$go === 'plan' ? 'required' : 'nullable', 'date'],
        ], ['send_at.required' => 'Please choose a day and a time.', 'body.required' => 'Please write the email first.']);

        $data['body'] = PostHtml::clean($data['body']);
        $when = ($data['send_at'] ?? null) ? Carbon::parse($data['send_at'], config('stats.timezone'))->utc() : null;
        if ($go === 'plan' && $when->isPast()) {
            throw ValidationException::withMessages(['send_at' => 'This time is over already.']);
        }

        // An automatic email keeps its state. A planned one that is changed waits until it is planned again.
        $campaign->fill(['send_at' => $when] + $data);
        if ($campaign->status !== 'auto') {
            $campaign->status = 'draft';
        }
        $campaign->save();
        $here = redirect()->to(route('admin.subscribers.index', ['edit' => $campaign->id]).'#form');

        if ($go === 'draft' || ($campaign->status === 'auto' && $go !== 'test')) {
            return $here->with('success', 'Saved.');
        }
        if (! Newsletter::ready()) {
            return $here->with('error', 'Saved. To send emails, please add your mailbox under Settings first.');
        }

        if ($go === 'test') {
            $me = $request->user();
            try {
                Newsletter::post($campaign, new Subscriber(['email' => $me->email, 'name' => $me->name]));
            } catch (Throwable $e) {
                report($e);

                return $here->with('error', 'The test could not be sent. Please check the mailbox under Settings.');
            }

            return $here->with('success', 'The test is on its way to '.$me->email.'.');
        }

        if ($go === 'plan') {
            $campaign->update(['status' => 'scheduled']);

            return redirect()->route('admin.subscribers.index')->with('success', 'Planned for '.$when->setTimezone(config('stats.timezone'))->format('j M Y, g:i A').'.');
        }

        if (! Subscriber::active()->exists()) {
            return $here->with('error', 'Nobody is on the list yet, so nothing was sent.');
        }
        $count = Newsletter::start($campaign);

        return redirect()->route('admin.subscribers.index')->with('success', "Sending to {$count} ".($count === 1 ? 'person' : 'people').' now. It goes a few at a time.');
    }

    public function preview(Request $request, Campaign $campaign)
    {
        $me = $request->user();

        return response(Newsletter::html($campaign, new Subscriber(['email' => $me->email, 'name' => $me->name])))->header('X-Robots-Tag', 'noindex');
    }

    public function copy(Campaign $campaign)
    {
        $copy = Campaign::create(['kind' => 'campaign', 'status' => 'draft'] + $campaign->only('subject', 'preview', 'body', 'post_id'));

        return redirect()->to(route('admin.subscribers.index', ['edit' => $copy->id]).'#form')->with('success', 'The copy is ready to edit.');
    }

    /** A planned email becomes a draft again, one that is on its way stops where it is. */
    public function stop(Campaign $campaign)
    {
        if ($campaign->status === 'scheduled') {
            $campaign->update(['status' => 'draft']);
        } elseif ($campaign->status === 'sending') {
            $campaign->update(['status' => 'stopped', 'sent_at' => now()]);
            $campaign->sends()->whereNull('sent_at')->delete();
        }

        return redirect()->route('admin.subscribers.index')->with('success', 'Stopped.');
    }

    public function destroy(Campaign $campaign)
    {
        abort_if($campaign->status === 'auto', 409);
        $campaign->delete();

        return redirect()->route('admin.subscribers.index')->with('success', 'Email deleted.');
    }
}
