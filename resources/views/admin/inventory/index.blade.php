@extends('layouts.admin')

@section('title', 'Inventory — Admin')
@section('page_title', 'Inventory & Stock Logs')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start mb-8">
        <div class="lg:col-span-5 card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Quick Stock Adjustment</h2>
            <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Product</label>
                    <select name="product_id" class="input-luxury">
                        @foreach ($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (Current: {{ $p->stock_quantity }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Quantity Change (+ to add, - to deduct)</label>
                    <input type="number" name="quantity_change" required class="input-luxury" placeholder="e.g. 15 or -3">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Reason / Note</label>
                    <input type="text" name="note" class="input-luxury" placeholder="New vendor restock">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Update Stock</button>
            </form>
        </div>

        <div class="lg:col-span-7 card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Low Stock Products</h2>
            @forelse ($lowStockProducts as $low)
                <div class="flex items-center justify-between py-2.5 border-b border-ivory-deep/50 text-sm">
                    <span>{{ $low->name }} ({{ $low->sku }})</span>
                    <x-badge variant="danger">{{ $low->stock_quantity }} left</x-badge>
                </div>
            @empty
                <p class="text-sm text-ink-muted">No products below low-stock threshold.</p>
            @endforelse
        </div>
    </div>

    <div class="card-luxury overflow-x-auto">
        <div class="px-6 py-4 border-b border-ivory-deep bg-ivory-soft flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-serif text-xl font-semibold text-celestial">Inventory Audit Log</h2>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search product, SKU, note..." class="input-luxury !w-52 !py-1.5 text-xs">
                <select name="reason" class="input-luxury !w-40 !py-1.5 text-xs">
                    <option value="">All Reasons</option>
                    <option value="order_placed" @selected(request('reason') === 'order_placed')>Order Placed</option>
                    <option value="order_cancelled" @selected(request('reason') === 'order_cancelled')>Order Cancelled</option>
                    <option value="admin_adjustment" @selected(request('reason') === 'admin_adjustment')>Admin Adjustment</option>
                </select>
                <button type="submit" class="btn-secondary !py-1.5 !px-3 text-xs">Filter</button>
                @if (request()->except('page'))
                    <a href="{{ route('admin.inventory.index') }}" class="text-xs text-ink-muted underline">Reset</a>
                @endif
            </form>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Change</th><th class="px-5 py-3">Stock After</th><th class="px-5 py-3">Reason</th><th class="px-5 py-3">Date</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($transactions as $tx)
                    @php
                        $txPreview = json_encode([
                            'title' => ($tx->product?->name ?? 'Product') . ($tx->variant ? ' (' . $tx->variant->name . ')' : ''),
                            'badge' => ($tx->quantity_change > 0 ? '+' : '') . $tx->quantity_change . ' Units',
                            'fields' => [
                                ['label' => 'Stock After', 'value' => (string) $tx->stock_after],
                                ['label' => 'Reason', 'value' => $tx->reason ?: 'Adjustment'],
                                ['label' => 'Note', 'value' => $tx->note ?: '—'],
                                ['label' => 'Logged At', 'value' => $tx->created_at->format('d M Y, h:i A')],
                            ],
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3 font-medium text-celestial">{{ $tx->product?->name }} @if($tx->variant) ({{ $tx->variant->name }}) @endif</td>
                        <td class="px-5 py-3 font-semibold {{ $tx->quantity_change >= 0 ? 'text-celestial' : 'text-red-600' }}">{{ $tx->quantity_change > 0 ? '+' . $tx->quantity_change : $tx->quantity_change }}</td>
                        <td class="px-5 py-3">{{ $tx->stock_after }}</td>
                        <td class="px-5 py-3 text-xs text-ink-muted">{{ $tx->reason }} &bull; {{ $tx->note }}</td>
                        <td class="px-5 py-3 text-xs text-ink-subtle">{{ $tx->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $txPreview }})"
                                viewTitle="View Audit Details"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$transactions" />
@endsection
