@extends('layouts.admin')

@section('title', 'Admin Users — Admin')
@section('page_title', 'Admin Users & Roles')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-4 card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Add Admin Staff</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <div><label class="block text-xs uppercase text-ink-muted mb-1">Name *</label><input type="text" name="name" required class="input-luxury"></div>
                <div><label class="block text-xs uppercase text-ink-muted mb-1">Email *</label><input type="email" name="email" required class="input-luxury"></div>
                <div><label class="block text-xs uppercase text-ink-muted mb-1">Password *</label><input type="password" name="password" required class="input-luxury"></div>
                <div>
                    <label class="block text-xs uppercase text-ink-muted mb-1">Role *</label>
                    <select name="role_id" class="input-luxury">
                        @foreach ($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Create Admin Account</button>
            </form>
        </div>

        <div class="lg:col-span-8 space-y-4">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search admin name or email..." class="input-luxury !w-56 !py-2 text-xs">
                <select name="role_id" class="input-luxury !w-40 !py-2 text-xs">
                    <option value="">All Roles</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r->id }}" @selected((int) request('role_id') === $r->id)>{{ $r->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Filter</button>
                @if (request()->except('page'))
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-ink-muted underline">Reset</a>
                @endif
            </form>

            <div class="card-luxury overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                    <tr><th class="px-5 py-3">User</th><th class="px-5 py-3">Role</th><th class="px-5 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-ivory-deep/60">
                    @foreach ($admins as $admin)
                        @php
                            $adminPreview = json_encode([
                                'title' => $admin->name,
                                'subtitle' => $admin->email,
                                'badge' => $admin->roles->pluck('name')->implode(', ') ?: 'Staff',
                                'fields' => [
                                    ['label' => 'Role', 'value' => $admin->roles->pluck('name')->implode(', ') ?: '—'],
                                    ['label' => 'Account Type', 'value' => $admin->id === auth()->id() ? 'Current Session' : 'Admin Staff'],
                                ],
                            ]);
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <p class="font-semibold text-celestial">{{ $admin->name }}</p>
                                <p class="text-xs text-ink-muted">{{ $admin->email }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('admin.users.update', $admin) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role_id" class="input-luxury !py-1.5 !w-36 text-xs">
                                        @foreach ($roles as $r)
                                            <option value="{{ $r->id }}" @selected($admin->roles->contains('id', $r->id))>{{ $r->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-secondary !py-1.5 !px-3 text-xs">Save</button>
                                </form>
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <x-admin-actions
                                    viewOnclick="window.openAdminQuickView({{ $adminPreview }})"
                                    viewTitle="View Admin Details"
                                    :deleteUrl="$admin->id !== auth()->id() ? route('admin.users.destroy', $admin) : null"
                                    confirmText="Remove this admin user?"
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            <x-pagination :paginator="$admins" />
        </div>
    </div>
@endsection
