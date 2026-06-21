@extends('layouts.structure')

@section('content')


<div class="form-wrapper">
    <div class="">

        <!-- Navigation Bar -->
        <div class="action-bar">
            <a href="{{ route('permissions.index') }}" class="btn-back">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Permissions List
            </a>
        </div>

        <!-- Main Input Canvas Box -->
        <div class="form-card">
            <div class="form-header-group">
                <h2 class="form-title">Edit Permission</h2>
                <p class="form-subtitle">Modify configuration vectors and runtime policies for this authorization scope.</p>
            </div>

            <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Permission Name Input Box -->
                <div class="input-group">
                    <label class="input-label" for="permission_name">
                        Permission Key Identifier
                    </label>
                    <div class="input-field-wrapper">
                        <div class="input-field-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="permission_name"
                            name="name"
                            value="{{ old('name', $permission->name) }}"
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
                        <span class="input-hint">Altering this token identifier might temporarily disrupt downstream application middleware filters using this target handle.</span>
                    @enderror
                </div>

                <!-- Form Action Buttons Block -->
                <div class="form-actions">
                    <a href="{{ route('permissions.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Update Permission Matrix
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
