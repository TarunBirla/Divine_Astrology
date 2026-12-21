<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalog Reset &amp; Sync — Crystal ऊर्जा</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#2A1E2E] antialiased py-12 px-4">
    <div class="max-w-3xl mx-auto rounded-3xl bg-white border border-[#EAE0F0] p-8 sm:p-10 shadow-xl space-y-6">
        <div class="border-b border-[#EAE0F0] pb-5">
            <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A059]">Curated Storefront Sync</span>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#5B3A62]">Catalog Reset &amp; Curated Sync</h1>
            <p class="mt-2 text-sm text-[#6E5A75]">
                Deletes old extra products/categories and seeds the curated Crystal ऊर्जा catalog, images, 50gm/100gm crystal stones, and 4 hero banners.
            </p>
        </div>

        @if ($errorMessage)
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ $errorMessage }}
            </div>
        @endif

        @if ($result)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 space-y-1">
                <p class="font-semibold">Old catalog cleared &amp; curated products + categories synced cleanly!</p>
                <p class="text-xs">Orders, users, consultations, and settings remained preserved.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Active Categories</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['categories_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Active Products</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['products_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Product Images</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['product_images_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">50gm / 100gm Variants</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['variants_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Wellness Meanings</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['meanings_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Active Hero Banners</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['banners_count'] }}</strong>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-4 border-t border-[#EAE0F0]">
                <a href="{{ route('home') }}" class="rounded-full bg-[#5B3A62] px-6 py-2.5 text-xs font-semibold text-white">Open Home &rarr;</a>
                <a href="{{ route('shop') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">Browse Curated Shop</a>
                <a href="{{ route('categories.index') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">View Categories</a>
            </div>
        @endif
    </div>
</body>
</html>
