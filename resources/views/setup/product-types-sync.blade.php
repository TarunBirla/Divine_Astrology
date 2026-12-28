<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Types &amp; Catalogue Sync — Crystal ऊर्जा</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#2A1E2E] antialiased py-12 px-4">
    <div class="max-w-3xl mx-auto rounded-3xl bg-white border border-[#EAE0F0] p-8 sm:p-10 shadow-xl space-y-6">
        <div class="border-b border-[#EAE0F0] pb-5">
            <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A059]">Product Types Sync</span>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#5B3A62]">Product Types &amp; Catalogue Synced</h1>
            <p class="mt-2 text-sm text-[#6E5A75]">
                Creates <code>product_types</code> &amp; <code>product_type_product</code> tables, seeds the 4 Product Types, and adds all PDF catalogue items with images (existing categories preserved untouched).
            </p>
        </div>

        @if ($errorMessage)
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ $errorMessage }}
            </div>
        @endif

        @if ($result)
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Product Types</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['product_types_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Type Assignments</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['links_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Total Products</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['products_count'] }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Categories (Untouched)</span>
                    <strong class="text-xl text-[#5B3A62]">{{ $result['categories_count'] }}</strong>
                </div>
            </div>

            @if ($result['product_types']->isNotEmpty())
                <div class="rounded-2xl border border-[#EAE0F0] divide-y divide-[#EAE0F0] text-sm">
                    @foreach ($result['product_types'] as $pt)
                        <div class="flex items-center justify-between px-4 py-3">
                            <div>
                                <p class="font-semibold text-[#5B3A62]">{{ $pt->name }}</p>
                                <p class="text-xs text-[#6E5A75]">/product-type/{{ $pt->slug }}</p>
                            </div>
                            <span class="rounded-full bg-[#F4EFF7] px-3 py-1 text-xs font-semibold text-[#5B3A62]">
                                {{ $pt->products_count }} products
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-wrap gap-3 pt-4 border-t border-[#EAE0F0]">
                <a href="{{ route('home') }}" class="rounded-full bg-[#5B3A62] px-6 py-2.5 text-xs font-semibold text-white">Open Home &rarr;</a>
                <a href="{{ route('product-types.index') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">View Product Types</a>
                <a href="{{ route('admin.product-types.index') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">Admin Product Types &rarr;</a>
            </div>
        @endif
    </div>
</body>
</html>
