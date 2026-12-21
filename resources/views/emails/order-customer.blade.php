<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Order Confirmation — Crystal ऊर्जा</title>
</head>
<body style="margin:0;padding:24px;background:#FAF7F2;font-family:Arial,Helvetica,sans-serif;color:#2A1E2E;">
    <div style="max-width:620px;margin:0 auto;background:#FFFFFF;border:1px solid #E6DCEB;border-radius:16px;overflow:hidden;">
        <div style="background:#4A2852;color:#FFFFFF;padding:22px 28px;">
            <h1 style="margin:0;font-size:22px;font-weight:600;">Crystal ऊर्जा</h1>
            <p style="margin:4px 0 0;font-size:12px;color:#E6C792;text-transform:uppercase;letter-spacing:1px;">
                Thank You For Your Order &bull; {{ $order->order_number }}
            </p>
        </div>

        <div style="padding:24px 28px;font-size:14px;line-height:1.6;">
            <p style="margin-top:0;">Namaste <strong>{{ $order->customer_name }}</strong>,</p>
            <p>We have received your order cleanly. Below is your order summary &amp; current payment status:</p>

            <table style="width:100%;border-collapse:collapse;margin:16px 0;border:1px solid #E6DCEB;">
                <thead>
                    <tr style="background:#FAF7F2;text-align:left;font-size:12px;color:#6E5A75;">
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;">Item</th>
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;">Qty</th>
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;text-align:right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;">
                                <strong>{{ $item->product_name }}</strong>
                                @if ($item->variant_name) <span style="font-size:12px;color:#6E5A75;">({{ $item->variant_name }})</span> @endif
                            </td>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;">{{ $item->quantity }}</td>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;text-align:right;">₹{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="margin:12px 0;font-size:15px;">
                <strong>Grand Total:</strong> <span style="color:#4A2852;font-weight:700;">₹{{ number_format((float) $order->grand_total, 2) }}</span><br>
                <span style="font-size:12px;color:#6E5A75;">Payment Method: {{ strtoupper(str_replace('_', ' ', $order->payment?->payment_method ?? 'manual_upi')) }} ({{ ucfirst($order->payment?->status ?? 'pending') }})</span>
            </p>

            <p style="font-size:12px;color:#6E5A75;margin-bottom:0;">
                Track anytime at: <a href="{{ route('order.track') }}" style="color:#4A2852;">Track Order</a><br>
                Crystal ऊर्जा &bull; WhatsApp: {{ config('divine.whatsapp_display', '+91 95753 70343') }}
            </p>
        </div>
    </div>
</body>
</html>
