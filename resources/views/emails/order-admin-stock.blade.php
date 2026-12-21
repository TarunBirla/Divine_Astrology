<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Order & Stock Report — Crystal ऊर्जा</title>
</head>
<body style="margin:0;padding:24px;background:#FAF7F2;font-family:Arial,Helvetica,sans-serif;color:#2A1E2E;">
    <div style="max-width:660px;margin:0 auto;background:#FFFFFF;border:1px solid #E6DCEB;border-radius:16px;overflow:hidden;">
        <div style="background:#4A2852;color:#FFFFFF;padding:22px 28px;">
            <h1 style="margin:0;font-size:21px;font-weight:600;">Crystal ऊर्जा — Admin Order &amp; Stock Alert</h1>
            <p style="margin:4px 0 0;font-size:12px;color:#E6C792;text-transform:uppercase;letter-spacing:1px;">
                Order {{ $order->order_number }} &bull; ₹{{ number_format((float) $order->grand_total, 2) }}
            </p>
        </div>

        <div style="padding:24px 28px;font-size:13px;line-height:1.6;">
            <p style="margin-top:0;">
                <strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_email }} &bull; {{ $order->customer_phone }})<br>
                <strong>Address:</strong> {{ $order->shipping_address_line_1 }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_postal_code }}<br>
                <strong>Payment:</strong> {{ strtoupper(str_replace('_', ' ', $order->payment?->payment_method ?? 'manual_upi')) }}
                @if ($order->payment?->transaction_reference) &bull; Ref: {{ $order->payment->transaction_reference }} @endif
            </p>

            <h2 style="font-size:15px;color:#4A2852;margin:18px 0 8px;">Ordered Items &amp; Remaining Available Stock</h2>
            <table style="width:100%;border-collapse:collapse;border:1px solid #E6DCEB;">
                <thead>
                    <tr style="background:#FAF7F2;text-align:left;font-size:11px;text-transform:uppercase;color:#6E5A75;">
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;">Product / Option</th>
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;">Ordered</th>
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;">Remaining Stock</th>
                        <th style="padding:10px 12px;border-bottom:1px solid #E6DCEB;text-align:right;">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stockReport as $row)
                        <tr>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;">
                                <strong>{{ $row['name'] }}</strong>
                                @if (!empty($row['variant'])) <br><span style="font-size:11px;color:#6E5A75;">{{ $row['variant'] }}</span> @endif
                                <br><span style="font-size:10px;color:#9E8BA5;">SKU: {{ $row['sku'] }}</span>
                            </td>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;font-weight:600;">{{ $row['ordered_qty'] }}</td>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;font-weight:700;color:{{ $row['remaining_stock'] <= 4 ? '#B91C1C' : '#166534' }};">
                                {{ $row['remaining_stock'] }} left
                            </td>
                            <td style="padding:10px 12px;border-bottom:1px solid #EFE8F5;text-align:right;">₹{{ number_format((float) $row['line_total'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
