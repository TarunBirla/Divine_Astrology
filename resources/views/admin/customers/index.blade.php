@extends('layouts.admin')

@section('title', 'Customers — Admin')
@section('page_title', 'Registered Customers')

@section('content')
    <div class="mb-6">
        <form method="GET" class="flex gap-2 max-w-md">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, email, phone..." class="input-luxury !py-2">
            <button type="submit" class="btn-secondary !py-2 !px-4">Search</button>
        </form>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Phone</th><th class="px-5 py-3">Orders</th><th class="px-5 py-3">Total Spend</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($customers as $c)
                    <tr>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-celestial">{{ $c->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $c->email }}</p>
                        </td>
                        <td class="px-5 py-3 text-ink-muted">{{ $c->phone ?: '—' }}</td>
                        <td class="px-5 py-3">{{ $c->orders_count }}</td>
                        <td class="px-5 py-3 font-semibold">₹{{ number_format((float) ($c->orders_sum_grand_total ?? 0), 2) }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('admin.customers.show', $c)"
                                viewTitle="View Customer Profile"
                            />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-ink-muted">No registered customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$customers" />
@endsection
