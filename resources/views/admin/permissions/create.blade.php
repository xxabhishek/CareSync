@extends('layouts.structure')

@section('content')

<div class="form-wrapper">
    <div class="">

        <div class="action-bar">
            <a href="{{ route('permissions.index') }}" class="btn-back">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Permissions List
            </a>
        </div>

        <div class="form-card">
            <div class="form-header-group">
                <h2 class="form-title">Create Permission</h2>
                <p class="form-subtitle">Provision a core authentication safeguard and global route gateway context.</p>
            </div>

            <form action="{{ route('permissions.store') }}" method="POST">
                @csrf

                <div class="input-group">
                    <label class="input-label" for="permission_name">
                        Permission Key Identifier
                    </label>
                    <div class="input-field-wrapper">
                        <div class="input-field-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="permission_name"
                            name="name"
                            value="{{ old('name') }}"
                            class="input-control @error('name') has-error @enderror"
                            placeholder="e.g., manage_medical_records"
                            autocomplete="off"
                            required
                        >
                    </div>

                    @error('name')
                        <div class="error-text">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            {{ $message }}
                        </div>
                    @else
                        <span class="input-hint">Use standard snake_case structure. Ensure names accurately specify functional modules (e.g. <code>edit_users</code>).</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('permissions.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Save Permission Scope
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
