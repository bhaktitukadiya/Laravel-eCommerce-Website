<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\ContactMessage;
use App\Models\ContactReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of contact message inquiries.
     */
    public function index(Request $request)
    {
        ContactMessage::ensureTablesExist();

        $perPage = in_array((int)$request->per_page, [10, 25, 50, 100]) ? (int)$request->per_page : 15;

        $query = ContactMessage::with(['user', 'replies'])->withCount('replies');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }

        $messages = $query->latest()->paginate($perPage)->withQueryString();

        $unreadCount = ContactMessage::where('is_read', false)->count();
        $totalCount  = ContactMessage::count();
        $closedCount = ContactMessage::where('status', 'closed')->count();
        $inProgressCount = ContactMessage::where('status', 'in_progress')->count();

        // Customer wise grouped summary
        $customerGroups = ContactMessage::select('email', 'name', 'user_id')
            ->selectRaw('COUNT(*) as total_threads')
            ->selectRaw('SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread_threads')
            ->selectRaw('MAX(created_at) as latest_inquiry')
            ->groupBy('email', 'name', 'user_id')
            ->orderByDesc('latest_inquiry')
            ->limit(10)
            ->get();

        return view('admin.contact_messages.index', compact(
            'messages',
            'unreadCount',
            'totalCount',
            'closedCount',
            'inProgressCount',
            'customerGroups'
        ));
    }

    /**
     * Display the specified conversation thread.
     */
    public function show(ContactMessage $contactMessage)
    {
        // Mark as read when admin views it
        if (!$contactMessage->is_read) {
            $contactMessage->update(['is_read' => true]);
        }

        $contactMessage->load(['user.orders', 'replies.user']);

        // Fetch other threads from the same customer (customer-wise conversation history)
        $customerOtherThreads = ContactMessage::where('email', $contactMessage->email)
            ->where('id', '!=', $contactMessage->id)
            ->latest()
            ->get();

        return view('admin.contact_messages.show', compact('contactMessage', 'customerOtherThreads'));
    }

    /**
     * Store an admin reply to the contact thread.
     */
    public function reply(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'message'    => 'required|string|max:10000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx,zip|max:5120',
            'status'     => 'nullable|string|in:new,in_progress,replied,closed',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('contact_attachments', 'public');
        }

        $admin = Auth::user();

        $reply = ContactReply::create([
            'contact_message_id' => $contactMessage->id,
            'user_id'            => $admin?->id,
            'sender_type'        => 'admin',
            'sender_name'        => $admin ? $admin->name : 'Store Support Team',
            'sender_email'       => $admin ? $admin->email : 'support@thehanger.com',
            'message'            => $request->message,
            'attachment'         => $attachmentPath,
        ]);

        $newStatus = $request->status ?: 'replied';
        $contactMessage->update([
            'status'          => $newStatus,
            'last_replied_at' => now(),
            'is_read'         => true,
        ]);

        // Attempt sending email notification to customer
        try {
            if (filter_var($contactMessage->email, FILTER_VALIDATE_EMAIL)) {
                Mail::to($contactMessage->email)->send(new ContactReplyMail($contactMessage, $reply));
            }
        } catch (\Throwable $e) {
            Log::warning('Could not send contact reply email: ' . $e->getMessage());
        }

        return redirect()->route('admin.contact-messages.show', $contactMessage->id)
            ->with('success', 'Your reply has been sent and recorded in the conversation thread.');
    }

    /**
     * Update the status of the contact message.
     */
    public function updateStatus(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'status' => 'required|string|in:new,in_progress,replied,closed',
        ]);

        $contactMessage->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Inquiry status updated to ' . $contactMessage->status_label . '.');
    }

    /**
     * Remove the specified contact message thread.
     */
    public function destroy(ContactMessage $contactMessage)
    {
        // Delete any attachments in replies
        foreach ($contactMessage->replies as $reply) {
            if ($reply->attachment && Storage::disk('public')->exists($reply->attachment)) {
                Storage::disk('public')->delete($reply->attachment);
            }
        }

        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Conversation thread deleted successfully.');
    }
}
