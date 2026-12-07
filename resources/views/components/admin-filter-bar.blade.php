@props([
    'action' => url()->current(),
    'placeholder' => 'Search...',
    'statusOptions' => ['active' => 'Active', 'inactive' => 'Hidden'],
    'statusName' => 'status',
    'addUrl' => null,
    'addLabel' => null,
])

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ $action }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" class="input-luxury !w-56 !py-2 text-xs">

        {{ $slot }}

        @if (!empty($statusOptions))
            <select name="{{ $statusName }}" class="input-luxury !w-36 !py-2 text-xs">
                <option value="">All Status</option>
                @foreach ($statusOptions as $val => $label)
                    <option value="{{ $val }}" @selected(request($statusName) === (string) $val)>{{ $label }}</option>
                @endforeach
            </select>
        @endif

        <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Filter</button>

        @if (request()->except('page'))
            <a href="{{ $action }}" class="text-xs text-ink-muted hover:text-celestial underline px-1">Reset</a>
        @endif
    </form>

    @if ($addUrl && $addLabel)
        <a href="{{ $addUrl }}" class="btn-primary !py-2.5 text-xs">{{ $addLabel }}</a>
    @endif
</div>
