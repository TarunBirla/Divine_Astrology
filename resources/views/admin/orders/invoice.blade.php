<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }} — Crystal ऊर्जा</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-white text-ink p-8 max-w-3xl mx-auto">
    <div class="flex justify-between items-start pb-6 border-b border-ivory-deep">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/newlogo.png') }}?v=2" alt="Crystal ऊर्जा" class="h-12 w-auto rounded-lg object-contain">
            <div>
                <h1 class="font-serif text-2xl font-bold text-celestial">Crystal ऊर्जा</h1>
                <p class="text-xs text-ink-muted mt-0.5">Tax / Order Invoice</p>
            </div>
        </div>
        <div class="text-right text-xs">
            <p class="font-semibold text-celestial text-base">{{ $order->order_number }}</p>
            <p class="text-ink-muted">Date: {{ $order->created_at->format('d M Y') }}</p>
            <p class="text-ink-muted">Payment: {{ ucfirst($order->payment?->status ?? 'pending') }}</p>
            @if ($order->delhivery_waybill || $order->tracking_number)
                <p class="text-ink-muted">Courier: {{ $order->courier_name ?: 'Delhivery' }} &bull; AWB: <span class="font-mono font-semibold">{{ $order->delhivery_waybill ?: $order->tracking_number }}</span></p>
            @endif
        </div>
    </div>

    <div class="my-6 text-sm">
        <p class="text-xs uppercase font-semibold text-ink-muted">Billed &amp; Shipped To</p>
        <p class="mt-1 font-semibold text-celestial">{{ $order->customer_name }}</p>
        <p class="text-ink-muted">{{ $order->customer_email }} &bull; {{ $order->customer_phone }}</p>
        <p class="text-ink-muted">{{ $order->shipping_address_line_1 }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_postal_code }}</p>
    </div>

    <table class="w-full text-sm border-y border-ivory-deep">
        <thead>
            <tr class="text-left text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <th class="py-2">Item</th><th class="py-2">SKU</th><th class="py-2">Qty</th><th class="py-2 text-right">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ivory-deep/50">
            @foreach ($order->items as $item)
                <tr>
                    <td class="py-2.5">{{ $item->product_name }} @if($item->variant_name) ({{ $item->variant_name }}) @endif</td>
                    <td class="py-2.5 text-xs text-ink-muted">{{ $item->sku }}</td>
                    <td class="py-2.5">{{ $item->quantity }}</td>
                    <td class="py-2.5 text-right font-semibold">₹{{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6 max-w-xs ml-auto space-y-1 text-sm">
        <div class="flex justify-between"><span>Subtotal</span><span>₹{{ number_format((float) $order->subtotal, 2) }}</span></div>
        <div class="flex justify-between"><span>Discount</span><span>-₹{{ number_format((float) $order->discount_total, 2) }}</span></div>
        <div class="flex justify-between"><span>Shipping</span><span>₹{{ number_format((float) $order->shipping_total, 2) }}</span></div>
        <div class="flex justify-between font-bold text-base text-celestial pt-2 border-t border-ivory-deep"><span>Total</span><span>₹{{ number_format((float) $order->grand_total, 2) }}</span></div>
    </div>

    <div class="mt-10 print:hidden">
        <button onclick="window.print()" class="btn-primary">Print Invoice</button>
    </div>
</body>
</html>
