@extends('layouts.admin')

@section('title', ($method->exists ? 'Edit' : 'Add') . ' Shipping Method — Admin')
@section('page_title', $method->exists ? 'Edit Shipping Method' : 'Add Shipping Method')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $method->exists ? route('admin.shipping.update', $method) : route('admin.shipping.store') }}" class="space-y-4">
            @csrf
            @if ($method->exists) @method('PUT') @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $method->name) }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Code</label><input type="text" name="code" value="{{ old('code', $method->code) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Cost (₹) *</label><input type="number" step="0.01" name="cost" value="{{ old('cost', $method->cost ?? 0) }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Free Above Amount (₹)</label><input type="number" step="0.01" name="free_above_amount" value="{{ old('free_above_amount', $method->free_above_amount) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Estimated Days</label><input type="text" name="estimated_days" value="{{ old('estimated_days', $method->estimated_days) }}" placeholder="3-5 business days" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $method->sort_order ?? 0) }}" class="input-luxury"></div>
            </div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Description</label><textarea name="description" rows="2" class="input-luxury">{{ old('description', $method->description) }}</textarea></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $method->exists ? $method->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $method->exists ? 'Update Method' : 'Create Method' }}</button>
        </form>
    </div>
@endsection
