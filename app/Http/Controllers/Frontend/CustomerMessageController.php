<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ContactReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerMessageController extends Controller
{
    /**
     * Display customer's support conversations.
     */
    public function index()
    {
        ContactMessage::ensureTablesExist();
        $user = Auth::user();
        $messages = ContactMessage::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->withCount('replies')
            ->latest()
            ->paginate(10);

        return view('frontend.account.messages.index', compact('messages'));
    }

    /**
     * Display a specific support conversation thread.
     */
    public function show(ContactMessage $message)
    {
        $user = Auth::user();

        // Authorize user
        if ($message->user_id !== $user->id && strcasecmp($message->email, $user->email) !== 0) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        $message->load('replies.user');

        return view('frontend.account.messages.show', compact('message'));
    }

    /**
     * Customer replies to conversation thread.
     */
    public function reply(Request $request, ContactMessage $message)
    {
        $user = Auth::user();

        if ($message->user_id !== $user->id && strcasecmp($message->email, $user->email) !== 0) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        $request->validate([
            'message'    => 'required|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx,zip|max:5120',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('contact_attachments', 'public');
        }

        ContactReply::create([
            'contact_message_id' => $message->id,
            'user_id'            => $user->id,
            'sender_type'        => 'customer',
            'sender_name'        => $user->name,
            'sender_email'       => $user->email,
            'message'            => $request->message,
            'attachment'         => $attachmentPath,
        ]);

        // Reopen or mark in progress, set is_read to false so admin gets notified of new customer message
        $message->update([
            'status'          => 'in_progress',
            'is_read'         => false,
            'last_replied_at' => now(),
        ]);

        return redirect()->route('customer.messages.show', $message->id)
            ->with('success', 'Your reply has been added to the conversation thread.');
    }
}
