@extends('layouts.admin')

@section('title', 'Newsletter Subscribers — Admin')
@section('page_title', 'Stay Connected Subscribers')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search subscriber email..." class="input-luxury !w-60 !py-2">
            <select name="status" class="input-luxury !w-40 !py-2">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Filter</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.subscribers.index') }}" class="text-xs text-ink-muted hover:text-celestial underline">Reset</a>
            @endif
        </form>
        <p class="text-xs text-ink-muted">Total: <strong class="text-celestial">{{ $subscribers->total() }}</strong> subscriber(s)</p>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Email Address</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Joined On</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($subscribers as $sub)
                    @php
                        $subPreview = json_encode([
                            'title' => $sub->email,
                            'badge' => $sub->is_active ? 'Active Subscriber' : 'Inactive',
                            'fields' => [
                                ['label' => 'Subscribed Date', 'value' => $sub->created_at?->format('d M Y, h:i A') ?? '—'],
                                ['label' => 'Source', 'value' => 'Footer Stay Connected Form'],
                            ],
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $sub->email }}</td>
                        <td class="px-5 py-3">
                            <x-badge variant="{{ $sub->is_active ? 'sage' : 'neutral' }}">{{ $sub->is_active ? 'Active' : 'Inactive' }}</x-badge>
                        </td>
                        <td class="px-5 py-3 text-xs text-ink-muted">{{ $sub->created_at?->format('d M Y, h:i A') ?? '—' }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $subPreview }})"
                                viewTitle="View Subscriber"
                                :deleteUrl="route('admin.subscribers.destroy', $sub)"
                                confirmText="Remove this subscriber?"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-sm text-ink-muted">No newsletter subscribers found yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$subscribers" />
@endsection
