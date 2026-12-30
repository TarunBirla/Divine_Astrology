@extends('layouts.app')

@section('title', ($page->seo_title ?? 'How to wear or place your Crystals — Ritual') . ' — Crystal ऊर्जा')
@section('meta_description', $page->seo_description ?? 'Follow this simple ritual to cleanse, energize, and set your intention before wearing or placing your crystal.')

@php
    $ritualSteps = [
        [
            'step' => '01',
            'icon' => 'droplets',
            'title' => 'Cleanse',
            'description' => 'Gently rinse your crystal with clean water and pat it dry with a soft cloth. (Note: Skip water for soft or porous stones such as Selenite, Pyrite, Lapis Lazuli, Turquoise, Fluorite, and Howlite.)',
        ],
        [
            'step' => '02',
            'icon' => 'wind',
            'title' => 'Purify',
            'description' => 'Pass your crystal through incense smoke for a few seconds to clear its energy.',
        ],
        [
            'step' => '03',
            'icon' => 'flame',
            'title' => 'Set Your Intention',
            'description' => 'Light a candle, then write your name and your personal intention on a piece of paper.',
        ],
        [
            'step' => '04',
            'icon' => 'sparkles',
            'title' => 'Wear & Commit',
            'description' => 'Put the crystal on or place it in your space while speaking your intention out loud. State your commitment—whether you plan to keep it for 30, 60, or 90 days.',
        ],
        [
            'step' => '05',
            'icon' => 'bookmark-check',
            'title' => 'Keep Your Note Safe',
            'description' => 'Blow out the candle and store your written intention in a safe place. Do not discard it.',
        ],
    ];
@endphp

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Ritual']]" />
            <span class="mt-4 eyebrow-label">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                Sacred Wearing Ritual
            </span>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl font-semibold text-celestial">How to wear or place your Crystals</h1>
            <p class="mt-3 text-sm sm:text-base text-ink-muted max-w-2xl">
                Follow this simple ritual to cleanse, energize, and set your intention before wearing or placing your crystal.
            </p>
        </div>
    </div>

    <div class="bg-cream-band py-14 sm:py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @foreach ($ritualSteps as $item)
                <article class="rounded-2xl border border-[#EAE0F0] bg-white p-6 sm:p-7 shadow-card flex items-start gap-5">
                    <div class="shrink-0 flex flex-col items-center">
                        <div class="h-12 w-12 rounded-full bg-ivory-soft border border-[#C8A46B]/50 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <span class="mt-2 text-[10px] font-bold tracking-[0.2em] text-[#A68249]">STEP {{ $item['step'] }}</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-serif text-2xl font-medium text-celestial">{{ $item['title'] }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['description'] }}</p>
                    </div>
                </article>
            @endforeach

            <div class="pt-4 text-center">
                <a href="{{ route('shop') }}" class="btn-gold px-7 py-3 text-sm inline-flex items-center justify-center gap-2">
                    Explore Crystal Bracelets &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection
