@extends('layouts.admin')

@section('title', 'Shipping Methods — Admin')
@section('page_title', 'Shipping Methods')

@section('content')
    <x-admin-filter-bar
        placeholder="Search shipping method..."
        :statusOptions="['active' => 'Active', 'inactive' => 'Disabled']"
        :addUrl="route('admin.shipping.create')"
        addLabel="+ Add Shipping Method"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Method</th><th class="px-5 py-3">Cost</th><th class="px-5 py-3">Free Above</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($methods as $m)
                    @php
                        $shippingPreview = json_encode([
                            'title' => $m->name,
                            'subtitle' => $m->estimated_days,
                            'badge' => $m->is_active ? 'Active Method' : 'Disabled',
                            'fields' => [
                                ['label' => 'Shipping Cost', 'value' => '₹' . number_format((float) $m->cost, 2)],
                                ['label' => 'Free Above', 'value' => $m->free_above_amount ? '₹' . number_format((float) $m->free_above_amount, 0) : 'Not applicable'],
                                ['label' => 'Delivery Estimate', 'value' => $m->estimated_days ?: '—'],
                            ],
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-celestial">{{ $m->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $m->estimated_days }}</p>
                        </td>
                        <td class="px-5 py-3">₹{{ number_format((float) $m->cost, 2) }}</td>
                        <td class="px-5 py-3">{{ $m->free_above_amount ? '₹' . number_format((float) $m->free_above_amount, 0) : '—' }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $m->is_active ? 'sage' : 'neutral' }}">{{ $m->is_active ? 'Active' : 'Disabled' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $shippingPreview }})"
                                viewTitle="View Shipping Details"
                                :editUrl="route('admin.shipping.edit', $m)"
                                :deleteUrl="route('admin.shipping.destroy', $m)"
                                confirmText="Delete this shipping method?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$methods" />
@endsection
