@extends('layouts.admin')

@section('title', ($certificate->exists ? 'Edit' : 'Add') . ' Certificate — Admin')
@section('page_title', $certificate->exists ? 'Edit Certificate' : 'Add Certificate')

@section('content')
    <div class="max-w-3xl card-luxury p-6 sm:p-8">
        <form method="POST" action="{{ $certificate->exists ? route('admin.certificates.update', $certificate) : route('admin.certificates.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($certificate->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Certificate Title *</label>
                    <input type="text" name="title" value="{{ old('title', $certificate->title) }}" required class="input-luxury" placeholder="e.g., Professional Diploma in Lal Kitab Astrology">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Conferred Title</label>
                    <input type="text" name="conferred_title" value="{{ old('conferred_title', $certificate->conferred_title) }}" class="input-luxury" placeholder="e.g., Lal Kitab Astrologer">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Recipient Name *</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', $certificate->recipient_name ?: 'Ankita Garg') }}" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Issuing Institute *</label>
                    <input type="text" name="issuing_institute" value="{{ old('issuing_institute', $certificate->issuing_institute ?: 'Academy Of Vedic Vidya') }}" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $certificate->slug) }}" class="input-luxury" placeholder="auto-generated if blank">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Student ID</label>
                    <input type="text" name="student_id" value="{{ old('student_id', $certificate->student_id) }}" class="input-luxury" placeholder="e.g., AVV_LK_1047">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Registration / ISO No.</label>
                    <input type="text" name="certificate_number" value="{{ old('certificate_number', $certificate->certificate_number) }}" class="input-luxury" placeholder="e.g., ISO 3050260811690">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Issue Date</label>
                    <input type="text" name="issued_date" value="{{ old('issued_date', $certificate->issued_date) }}" class="input-luxury" placeholder="e.g., 17 Aug 2026">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $certificate->sort_order ?? 1) }}" min="0" class="input-luxury">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Accreditation Note</label>
                    <input type="text" name="accreditation_note" value="{{ old('accreditation_note', $certificate->accreditation_note) }}" class="input-luxury">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Description</label>
                <textarea name="description" rows="3" class="input-luxury">{{ old('description', $certificate->description) }}</textarea>
            </div>

            @if ($certificate->image_url)
                <div class="rounded-xl border border-ivory-deep p-3 inline-block bg-ivory-soft">
                    <img src="{{ $certificate->image_url }}" alt="{{ $certificate->title }}" class="h-36 w-auto object-contain rounded">
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Certificate Image (JPG/PNG/WebP)</label>
                    <input type="file" name="image" accept="image/*" class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Original PDF (Optional)</label>
                    <input type="file" name="pdf" accept="application/pdf" class="input-luxury">
                </div>
            </div>

            <div class="flex items-center gap-6 text-xs">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $certificate->exists ? $certificate->is_featured : true))> Featured</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $certificate->exists ? $certificate->is_active : true))> Active / Visible</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">{{ $certificate->exists ? 'Update Certificate' : 'Create Certificate' }}</button>
                <a href="{{ route('admin.certificates.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
