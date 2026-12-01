@extends('layouts.app')

@section('title', ($page->seo_title ?: $page->title) . ' — Divine Astrology')
@section('meta_description', $page->seo_description ?: $page->title)

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => $page->title]]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $page->title }}</h1>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <article class="rounded-3xl border border-ivory-deep bg-white p-8 sm:p-12 shadow-card prose prose-stone max-w-none">
            {!! $page->content !!}
        </article>
    </div>
@endsection
