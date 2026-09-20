<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    /**
     * Subscribe email to newsletter updates with JSON & Redirect response support.
     */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'Please enter a valid email address.',
            'email.email'    => 'Please provide a legitimate email address format.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $validator->errors()->first('email'),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $email = strtolower(trim($request->email));
        $subscriber = Subscriber::firstOrNew(['email' => $email]);

        if ($subscriber->exists && $subscriber->status) {
            $message = 'You are already subscribed to our newsletter updates!';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'info',
                    'message' => $message,
                ]);
            }
            return back()->with('info', $message);
        }

        $subscriber->status = true;
        $subscriber->subscribed_at = now();
        $subscriber->unsubscribed_at = null;
        $subscriber->save();

        $message = 'Thank you for subscribing! Check your inbox for exclusive updates and special offers.';
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
