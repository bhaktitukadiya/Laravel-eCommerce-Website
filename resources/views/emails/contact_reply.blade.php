<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reply to your inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; background-color: #f9fafb;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
        <div style="background-color: #111827; color: #ffffff; padding: 20px 24px;">
            <h2 style="margin: 0; font-size: 20px; font-weight: bold;">{{ \App\Models\SiteSetting::get('site_name', 'The Hanger Store') }}</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: #9ca3af;">Support & Inquiry Response</p>
        </div>
        
        <div style="padding: 24px;">
            <p style="font-size: 15px; margin-top: 0;">Hello <strong>{{ $contactMessage->name }}</strong>,</p>
            <p style="font-size: 14px; color: #4b5563;">Our support team has replied to your message regarding <strong>"{{ $contactMessage->subject }}"</strong> (Ticket #{{ $contactMessage->id }}):</p>
            
            <div style="background-color: #f3f4f6; border-left: 4px solid #111827; padding: 16px; margin: 20px 0; border-radius: 4px;">
                <p style="margin: 0; font-size: 14px; color: #1f2937; white-space: pre-line;">{{ $reply->message }}</p>
            </div>

            @if($reply->attachment)
                <p style="font-size: 13px; color: #6b7280;">
                    Attachment: <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" style="color: #2563eb;">View Attached File</a>
                </p>
            @endif

            <div style="border-top: 1px solid #e5e7eb; margin-top: 24px; padding-top: 16px; font-size: 13px; color: #6b7280;">
                <p style="margin: 0 0 8px;"><strong>Original Message:</strong></p>
                <blockquote style="margin: 0; padding-left: 12px; border-left: 2px solid #d1d5db; color: #6b7280; font-size: 13px; font-style: italic;">
                    {{ $contactMessage->message }}
                </blockquote>
            </div>

            <p style="margin-top: 24px; font-size: 13px; color: #6b7280;">
                You can also view this conversation and reply directly in your customer account portal at any time.
            </p>
        </div>

        <div style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 16px 24px; text-align: center; font-size: 12px; color: #9ca3af;">
            &copy; {{ date('Y') }} {{ \App\Models\SiteSetting::get('site_name', 'The Hanger Store') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
