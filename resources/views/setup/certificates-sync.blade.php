<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificates Sync — Crystal ऊर्जा</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#2A1E2E] antialiased py-12 px-4">
    <div class="max-w-3xl mx-auto rounded-3xl bg-white border border-[#EAE0F0] p-8 sm:p-10 shadow-xl space-y-6">
        <div class="border-b border-[#EAE0F0] pb-5">
            <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A059]">Credentials &amp; Lab Reports Sync</span>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#5B3A62]">Certificates Synced Successfully</h1>
            <p class="mt-2 text-sm text-[#6E5A75]">
                Safely inserts or updates official diplomas, Myastro certification, Divine Jyottish &amp; Healing Centre courses, and H.R.C. crystal lab reports without touching orders or catalog products.
            </p>
        </div>

        @if ($errorMessage)
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ $errorMessage }}
            </div>
        @endif

        @if ($result)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 space-y-1">
                <p class="font-semibold">{{ $result['synced_count'] }} certificates synced ({{ $result['certificates_count'] }} active certificates total).</p>
                <p class="text-xs">All products, orders, consultations, users, and settings remained untouched.</p>
            </div>

            <div class="space-y-2.5 text-xs">
                @foreach ($result['certificates'] as $item)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] px-4 py-3">
                        <div>
                            <strong class="block text-sm text-[#5B3A62]">{{ $item['title'] }}</strong>
                            <span class="text-[#6E5A75]">{{ $item['issuing_institute'] }}</span>
                        </div>
                        <div class="text-right text-[#6E5A75]">
                            @if (!empty($item['certificate_number']))
                                <span class="font-mono font-semibold text-[#5B3A62] block">{{ $item['certificate_number'] }}</span>
                            @endif
                            @if (!empty($item['issued_date']))
                                <span>{{ $item['issued_date'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-3 pt-4 border-t border-[#EAE0F0]">
                <a href="{{ route('certificates.index') }}" class="rounded-full bg-[#5B3A62] px-6 py-2.5 text-xs font-semibold text-white">View Certificates Page &rarr;</a>
                <a href="{{ route('home') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">Open Home</a>
            </div>
        @endif
    </div>
</body>
</html>
