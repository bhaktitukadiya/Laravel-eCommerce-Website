<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterMail;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Mail;

class SubscriberController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:subscriber.view', only: ['index', 'show']),
            new Middleware('permission:subscriber.create', only: ['sendMailForm', 'sendMail']),
            new Middleware('permission:subscriber.edit', only: ['toggleStatus']),
            new Middleware('permission:subscriber.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $perPage = in_array((int)$request->per_page, [10, 25, 50, 100]) ? (int)$request->per_page : 10;

        $query = Subscriber::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('email', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $subscribers = $query->latest()->paginate($perPage)->withQueryString();
        $totalSubscribers = Subscriber::count();
        $activeSubscribers = Subscriber::where('status', true)->count();

        return view('admin.subscribers.index', compact('subscribers', 'totalSubscribers', 'activeSubscribers'));
    }

    public function toggleStatus(Subscriber $subscriber)
    {
        $newStatus = !$subscriber->status;
        $subscriber->update([
            'status' => $newStatus,
            'unsubscribed_at' => $newStatus ? null : now(),
        ]);

        $statusText = $newStatus ? 'activated' : 'unsubscribed';

        return back()->with('success', "Subscriber {$subscriber->email} marked as {$statusText}.");
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.subscribers.index')->with('success', 'Subscriber deleted successfully.');
    }

    /**
     * Display Email Campaign composer view.
     */
    public function sendMailForm(Request $request)
    {
        $selectedSubscriberId = $request->query('subscriber_id');
        $targetSubscriber = $selectedSubscriberId ? Subscriber::find($selectedSubscriberId) : null;
        $activeSubscribersCount = Subscriber::where('status', true)->count();

        return view('admin.subscribers.send_mail', compact('targetSubscriber', 'activeSubscribersCount'));
    }

    /**
     * Send email campaign to selected or all active subscribers.
     */
    public function sendMail(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'recipient_type' => 'required|in:all,selected',
            'subscriber_id' => 'required_if:recipient_type,selected|nullable|exists:subscribers,id',
        ]);

        if ($request->recipient_type === 'selected' && $request->subscriber_id) {
            $subscribers = Subscriber::where('id', $request->subscriber_id)->where('status', true)->get();
        } else {
            $subscribers = Subscriber::where('status', true)->get();
        }

        if ($subscribers->isEmpty()) {
            return back()->with('error', 'No active subscribers found for sending email campaign.');
        }

        $sentCount = 0;
        foreach ($subscribers as $sub) {
            try {
                Mail::to($sub->email)->send(new NewsletterMail($request->subject, $request->message));
                $sentCount++;
            } catch (\Exception $e) {
                // Continue sending to next subscriber
            }
        }

        return redirect()->route('admin.subscribers.index')->with('success', "Email campaign '{$request->subject}' sent successfully to {$sentCount} subscriber(s).");
    }
}
