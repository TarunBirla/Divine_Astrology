@extends('layouts.admin')

@section('title', 'Certificates — Admin')
@section('page_title', 'Certificates & Credentials')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-xs text-ink-muted">Manage official diplomas and certificates displayed on <a href="{{ route('certificates.index') }}" target="_blank" class="text-celestial font-semibold underline">/certificates</a>.</p>
        <a href="{{ route('admin.certificates.create') }}" class="btn-primary !py-2.5">+ Add Certificate</a>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Preview</th>
                    <th class="px-5 py-3">Title &amp; Conferred Role</th>
                    <th class="px-5 py-3">Recipient &amp; Institute</th>
                    <th class="px-5 py-3">Student ID / Date</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($certificates as $cert)
                    @php
                        $certPreview = json_encode([
                            'title' => $cert->title,
                            'subtitle' => $cert->conferred_title ?: $cert->recipient_name,
                            'badge' => $cert->is_active ? 'Active Certificate' : 'Hidden',
                            'image' => $cert->image_url,
                            'fields' => [
                                ['label' => 'Recipient', 'value' => $cert->recipient_name ?: '—'],
                                ['label' => 'Issuing Institute', 'value' => $cert->issuing_institute ?: '—'],
                                ['label' => 'Student ID', 'value' => $cert->student_id ?: '—'],
                                ['label' => 'Issued Date', 'value' => $cert->issued_date ?: '—'],
                            ],
                            'linkUrl' => route('certificates.index'),
                            'linkLabel' => 'Open /certificates',
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3">
                            @if ($cert->image_url)
                                <img src="{{ $cert->image_url }}" alt="{{ $cert->title }}" class="h-12 w-16 object-cover rounded border border-ivory-deep">
                            @else
                                <div class="h-12 w-16 rounded border border-ivory-deep bg-ivory-soft flex items-center justify-center text-champagne-dark">
                                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <span class="font-semibold text-celestial block">{{ $cert->title }}</span>
                            @if ($cert->conferred_title)
                                <span class="text-xs text-champagne-dark font-medium">{{ $cert->conferred_title }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs">
                            <span class="font-medium text-ink block">{{ $cert->recipient_name }}</span>
                            <span class="text-ink-muted">{{ $cert->issuing_institute }}</span>
                        </td>
                        <td class="px-5 py-3 text-xs">
                            <span class="font-mono text-ink block">{{ $cert->student_id ?: '—' }}</span>
                            <span class="text-ink-muted">{{ $cert->issued_date ?: '—' }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <x-badge variant="{{ $cert->is_active ? 'sage' : 'neutral' }}">{{ $cert->is_active ? 'Active' : 'Hidden' }}</x-badge>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $certPreview }})"
                                viewTitle="Preview Certificate"
                                :editUrl="route('admin.certificates.edit', $cert)"
                                :deleteUrl="route('admin.certificates.destroy', $cert)"
                                confirmText="Delete this certificate?"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-ink-muted">No certificates added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$certificates" />
@endsection
