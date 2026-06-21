@extends('layouts.structure')

@section('content')

<div class="w-full min-h-screen p-6 cs-canvas">
    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="cs-header p-4 flex flex-wrap justify-between items-center gap-4 shadow-sm mb-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-8 bg-indigo-600 rounded-full inline-block"></span>
                    Edit Hospital
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Update hospital details</p>
            </div>
            <a href="{{ route('hospitals.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 cs-btn-secondary text-xs font-bold rounded-lg border border-slate-200 no-underline hover:bg-gray-200 transition">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to List
            </a>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
            <div id="validationAlert" class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 flex items-start justify-between shadow-sm mb-4">
                <div class="flex items-start gap-3">
                    <div class="p-1 bg-red-100 rounded-full flex-shrink-0 mt-0.5">
                        <svg class="text-red-600" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <div class="text-sm font-medium text-red-800">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button onclick="this.closest('#validationAlert').style.display='none'" class="text-red-600 hover:text-red-800 transition p-1 rounded hover:bg-red-100 flex-shrink-0">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="12"></line>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Form Card -->
        <div class="cs-card p-6 shadow-sm">
            <form action="{{ route('hospitals.update', $hospital->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div>
                    <label class="cs-label">Hospital Name <span class="text-red-500">*</span></label>
                    <div class="relative mt-1">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18Z"></path>
                                <path d="M10 9h4M10 13h4M10 17h4"></path>
                            </svg>
                        </span>
                        <input type="text" name="name" id="name"
                               class="cs-input pl-11 py-3 text-base"
                               placeholder="e.g. St. Mary's General Hospital"
                               value="{{ old('name', $hospital->name) }}"
                               required autofocus>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">Changes will be applied immediately across the system.</p>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1.5 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Slug (read-only) -->
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <label class="cs-label text-gray-400">Current Slug</label>
                    <div class="font-mono text-sm text-gray-500 bg-gray-50 px-4 py-2 rounded-lg border border-gray-200">
                        {{ $hospital->slug }}
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5">The slug will be auto-updated when the name changes.</p>
                </div>

                <!-- Preview Slug (auto-generated) -->
                <div class="mt-4">
                    <label class="cs-label text-gray-400">Preview Slug</label>
                    <div class="font-mono text-sm text-cyan-600 bg-cyan-50 px-4 py-2 rounded-lg border border-cyan-200">
                        <span id="slugPreview">{{ $hospital->slug }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5">Preview of the slug that will be generated from the new name.</p>
                </div>

                <!-- Metadata -->
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex flex-wrap gap-4 text-xs text-gray-400">
                        <span>Created: {{ $hospital->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</span>
                        @if($hospital->updated_at && $hospital->updated_at != $hospital->created_at)
                            <span>• Last updated: {{ $hospital->updated_at->format('d M Y, h:i A') }}</span>
                        @endif
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-wrap justify-end gap-3 mt-6 pt-5 border-t border-gray-100">
                    <a href="{{ route('hospitals.index') }}"
                       class="px-6 py-2.5 cs-btn-secondary text-sm font-bold rounded-lg border border-slate-200 no-underline hover:bg-gray-200 transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 cs-btn-primary text-sm font-bold rounded-lg shadow-sm hover:shadow-md transition">
                        <svg width="16" height="16" class="inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Update Hospital
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    // Auto-generate slug preview
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugPreview = document.getElementById('slugPreview');

        nameInput.addEventListener('input', function() {
            const value = this.value.trim();
            if (value) {
                const slug = value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                slugPreview.textContent = slug;
            } else {
                slugPreview.textContent = '{{ $hospital->slug }}';
            }
        });
    });
</script>

@endsection
