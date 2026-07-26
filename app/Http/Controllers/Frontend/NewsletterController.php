<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Subscribe email to newsletter.
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $subscriber = Subscriber::firstOrNew(['email' => $request->email]);
        
        if ($subscriber->exists && $subscriber->status) {
            return back()->with('info', 'You are already subscribed to our newsletter updates.');
        }

        $subscriber->status = true;
        $subscriber->subscribed_at = now();
        $subscriber->unsubscribed_at = null;
        $subscriber->save();

        return back()->with('success', 'Thank you for subscribing to our newsletter updates!');
    }
}
