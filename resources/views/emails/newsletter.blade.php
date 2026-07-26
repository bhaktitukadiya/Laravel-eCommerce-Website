<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $subjectText }}</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .header { background: #0d6efd; color: #ffffff; padding: 20px; text-align: center; }
        .content { padding: 30px; line-height: 1.6; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d; border-top: 1px solid #e9ecef; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">{{ config('app.name', 'Our Store') }}</h2>
        </div>
        <div class="content">
            <h3 style="color: #0d6efd; margin-top:0;">{{ $subjectText }}</h3>
            {!! nl2br(e($bodyMessage)) !!}
        </div>
        <div class="footer">
            <p>You are receiving this email because you subscribed to updates from {{ config('app.name') }}.</p>
        </div>
    </div>
</body>
</html>
