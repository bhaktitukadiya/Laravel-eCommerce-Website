<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /** Display the About Us page. */
    public function about()
    {
        return view('frontend.pages.about');
    }

    /** Display the Contact page. */
    public function contact()
    {
        \App\Models\ContactMessage::ensureTablesExist();
        return view('frontend.pages.contact');
    }

    /** Handle Contact form submission. */
    public function contactSubmit(Request $request)
    {
        \App\Models\ContactMessage::ensureTablesExist();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $userId = \Illuminate\Support\Facades\Auth::id();
        if (!$userId) {
            $existingUser = \App\Models\User::where('email', $request->email)->first();
            $userId = $existingUser?->id;
        }

        $contactMessage = \App\Models\ContactMessage::create([
            'user_id' => $userId,
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => 'new',
            'is_read' => false,
        ]);

        // Create the initial customer message in the conversation thread
        \App\Models\ContactReply::create([
            'contact_message_id' => $contactMessage->id,
            'user_id'            => $userId,
            'sender_type'        => 'customer',
            'sender_name'        => $request->name,
            'sender_email'       => $request->email,
            'message'            => $request->message,
        ]);

        return back()->with('success', 'Thank you! Your inquiry (Ticket #' . $contactMessage->id . ') has been received. Our concierge support team will reply shortly.');
    }

    /** Display the FAQ page. */
    public function faq()
    {
        return view('frontend.pages.faq');
    }

    /** Display the Terms & Conditions page. */
    public function terms()
    {
        return view('frontend.pages.terms');
    }

    /** Display the Privacy Policy page. */
    public function privacy()
    {
        return view('frontend.pages.privacy');
    }

    /** Display the Shipping Policy page. */
    public function shipping()
    {
        return view('frontend.pages.shipping');
    }
}