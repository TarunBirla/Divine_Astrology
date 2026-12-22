<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gateway &amp; Delhivery Sync — Crystal ऊर्जा</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#2A1E2E] antialiased py-12 px-4">
    <div class="max-w-3xl mx-auto rounded-3xl bg-white border border-[#EAE0F0] p-8 sm:p-10 shadow-xl space-y-6">
        <div class="border-b border-[#EAE0F0] pb-5">
            <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A059]">Live Database &amp; API Setup</span>
            <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#5B3A62]">Razorpay &amp; Delhivery Schema Synced</h1>
            <p class="mt-2 text-sm text-[#6E5A75]">
                Creates or updates gateway transaction columns, Delhivery shipment tracking fields, and <code>delhivery_logs</code> safely without altering existing data.
            </p>
        </div>

        @if ($errorMessage)
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ $errorMessage }}
            </div>
        @endif

        @if ($result)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 space-y-1">
                <p class="font-semibold">All gateway &amp; Delhivery shipping tables/columns are up to date!</p>
                <p class="text-xs">{{ $result['migration_output'] }}</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Delhivery API</span>
                    <strong class="text-base text-[#5B3A62]">{{ $result['delhivery_enabled'] ? 'Token Configured (' . ucfirst($result['delhivery_mode']) . ')' : 'Not Configured' }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Razorpay Mode</span>
                    <strong class="text-base text-[#5B3A62]">{{ strtoupper($result['razorpay_mode']) }}</strong>
                </div>
                <div class="rounded-xl border border-[#EAE0F0] bg-[#FAF7F2] p-4">
                    <span class="block text-[#6E5A75]">Payments / Logs</span>
                    <strong class="text-base text-[#5B3A62]">{{ $result['payments_count'] }} / {{ $result['transactions_count'] }} Txns</strong>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-4 border-t border-[#EAE0F0]">
                <a href="{{ route('admin.settings.index') }}" class="rounded-full bg-[#5B3A62] px-6 py-2.5 text-xs font-semibold text-white">Open Admin Settings &rarr;</a>
                <a href="{{ route('admin.payments.index') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">Admin Payments</a>
                <a href="{{ route('admin.payments.transactions') }}" class="rounded-full border border-[#EAE0F0] px-6 py-2.5 text-xs font-semibold text-[#5B3A62]">Admin Transactions</a>
            </div>
        @endif
    </div>
</body>
</html>
