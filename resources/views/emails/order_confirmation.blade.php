<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation #{{ $order->order_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 20px; color: #1a1a1a; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border: 1px solid #e5e5e5; }
        .header { text-align: center; border-bottom: 2px solid #111; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .order-meta { margin-bottom: 25px; font-size: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th { text-align: left; padding: 10px; border-bottom: 2px solid #ddd; font-size: 13px; text-transform: uppercase; }
        td { padding: 12px 10px; border-bottom: 1px solid #eee; font-size: 14px; }
        .text-right { text-align: right; }
        .total-row td { font-weight: bold; border-top: 2px solid #111; }
        .footer { text-align: center; font-size: 12px; color: #888; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ \App\Models\SiteSetting::get('site_name', 'YourWish Store') }}</h1>
            <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Thank you for your order!</p>
        </div>

        <div class="order-meta">
            <p><strong>Order Number:</strong> #{{ $order->order_number }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
            <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
            <p><strong>Shipping To:</strong> {{ $order->shipping_name }}, {{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        {{ $item->product_name ?? ($item->product->name ?? 'Product') }}
                        @if($item->variant_info)
                            <br><small style="color: #777;">{{ $item->variant_info }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ format_currency($item->price) }}</td>
                    <td class="text-right">{{ format_currency($item->total ?? ($item->price * $item->quantity)) }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                    <td class="text-right">{{ format_currency($order->subtotal ?? $order->total_amount) }}</td>
                </tr>
                @if($order->discount_amount > 0)
                <tr>
                    <td colspan="3" class="text-right"><strong>Discount:</strong></td>
                    <td class="text-right">-{{ format_currency($order->discount_amount) }}</td>
                </tr>
                @endif
                @if($order->shipping_cost > 0)
                <tr>
                    <td colspan="3" class="text-right"><strong>Shipping:</strong></td>
                    <td class="text-right">{{ format_currency($order->shipping_cost) }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td colspan="3" class="text-right">Total:</td>
                    <td class="text-right">{{ format_currency($order->total_amount) }}</td>
                </tr>
            </tbody>
        </table>

        <p style="font-size: 14px; line-height: 1.6; color: #444;">
            If you have any questions about your order, simply reply to this email or visit our website.
        </p>

        <div class="footer">
            &copy; {{ date('Y') }} {{ \App\Models\SiteSetting::get('site_name', 'YourWish Store') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
