@extends('layouts.admin')

@section('title', 'Page QR Codes — Admin')
@section('page_title', 'Page-Wise QR Codes')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-ivory-deep bg-white p-5 shadow-card">
        <div>
            <h2 class="font-serif text-xl font-semibold text-celestial">Shareable Website QR Codes</h2>
            <p class="mt-1 text-xs text-ink-muted">
                Scan or download high-resolution QR codes for your Home and Consultation Booking pages. Active base URL:
                <strong class="text-celestial">{{ $baseUrl }}</strong>
            </p>
        </div>

        @unless ($isAlreadyLiveHost)
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a
                    href="{{ route('admin.qr-codes.index', ['domain' => 'current']) }}"
                    class="rounded-full border px-3.5 py-2 font-semibold transition {{ $domainMode === 'current' ? 'bg-celestial text-white border-celestial' : 'bg-ivory-soft text-ink border-ivory-deep hover:border-champagne' }}"
                >
                    Current Server ({{ parse_url($currentHostBase, PHP_URL_HOST) ?: 'Current' }})
                </a>
                <a
                    href="{{ route('admin.qr-codes.index', ['domain' => 'live']) }}"
                    class="rounded-full border px-3.5 py-2 font-semibold transition {{ $domainMode === 'live' ? 'bg-celestial text-white border-celestial' : 'bg-ivory-soft text-ink border-ivory-deep hover:border-champagne' }}"
                >
                    Live Domain (astrology.nimadtech.in)
                </a>
            </div>
        @endunless
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($cards as $card)
            <div
                class="card-luxury flex flex-col justify-between p-6 sm:p-7"
                x-data="{ copied: false }"
            >
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <x-badge variant="gold">{{ $card['badge'] }}</x-badge>
                            <h3 class="mt-3 font-serif text-2xl font-semibold text-celestial">{{ $card['title'] }}</h3>
                            <p class="mt-1 text-xs text-ink-muted leading-relaxed">{{ $card['subtitle'] }}</p>
                        </div>
                    </div>

                    <div class="my-6 flex flex-col items-center justify-center rounded-2xl border border-ivory-deep bg-ivory-soft/80 p-6">
                        <div class="rounded-2xl border border-[#C8A46B]/50 bg-white p-4 shadow-sm">
                            {!! $card['svg'] !!}
                        </div>
                        <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-champagne-dark">
                            Scan with Phone Camera
                        </p>
                    </div>

                    <div class="rounded-xl border border-ivory-deep bg-white px-3.5 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-xs font-mono text-celestial truncate select-all">{{ $card['url'] }}</span>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button
                                type="button"
                                @click="navigator.clipboard?.writeText(@js($card['url'])); copied = true; setTimeout(() => copied = false, 2000)"
                                class="inline-flex items-center gap-1 rounded-lg border border-ivory-deep bg-ivory-soft px-2.5 py-1.5 text-[11px] font-semibold text-celestial hover:border-champagne transition cursor-pointer"
                            >
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span x-text="copied ? 'Copied' : 'Copy'">Copy</span>
                            </button>
                            <a
                                href="{{ $card['url'] }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-1 rounded-lg border border-ivory-deep bg-white px-2.5 py-1.5 text-[11px] font-semibold text-ink-muted hover:text-celestial hover:border-champagne transition"
                            >
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                <span>Open</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-ivory-deep grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a
                        href="{{ $card['download_png_url'] }}"
                        class="btn-primary justify-center !py-2.5 text-xs"
                    >
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Download PNG (800px)</span>
                    </a>
                    <a
                        href="{{ $card['download_svg_url'] }}"
                        class="btn-secondary justify-center !py-2.5 text-xs"
                    >
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Download SVG (Print)</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
