<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

/** The messages from the contact form. */
class MessageController extends Controller
{
    public function index()
    {
        return view('admin.messages.index', [
            'messages' => ContactMessage::latest()->latest('id')->paginate(25),
        ]);
    }

    /** Opening a message marks it as read. */
    public function show(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return view('admin.messages.show', ['message' => $message]);
    }

    public function unread(ContactMessage $message)
    {
        $message->update(['is_read' => false]);

        return redirect()->route('admin.messages.index');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
