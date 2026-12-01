@props([
    'name' => 'modal',
    'title' => '',
])

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
>
    <div class="fixed inset-0 bg-ink/40 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative w-full max-w-xl rounded-2xl bg-ivory p-6 shadow-2xl border border-ivory-deep">
        <div class="flex items-center justify-between pb-4 border-b border-ivory-deep">
            <h3 class="font-serif text-xl font-semibold text-celestial">{{ $title }}</h3>
            <button type="button" @click="open = false" class="p-1.5 rounded-lg hover:bg-ivory-soft">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="mt-4">
            {{ $slot }}
        </div>
    </div>
</div>
