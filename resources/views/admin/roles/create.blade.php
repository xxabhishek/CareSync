@extends('layouts.structure')

@section('content')
<div class="form-wrapper">
    <div class="">

        <!-- Navigation Bar -->
        <div class="action-bar">
            <a href="{{ route('roles.index') }}" class="btn-back">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Roles Matrix
            </a>
        </div>

        <!-- Main Input Canvas Box -->
        <div class="form-card">
            <div class="form-header-group">
                <h2 class="form-title">Create New Role</h2>
            </div>

            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <!-- Role Name Input Box -->
                <div class="input-group">
                    <label class="input-label" for="role_name">
                        Role Designation Title
                    </label>
                    <div class="input-field-wrapper">
                        <div class="input-field-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="role_name"
                            name="name"
                            value="{{ old('name') }}"
                            class="input-control @error('name') has-error @enderror"
                            placeholder="e.g., Medical Officer"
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
                        <span class="input-hint">Provide a recognizable name that details functional identity inside the team (e.g. <code>Billing Administrator</code>).</span>
                    @enderror
                </div>

                <!-- Form Action Buttons Block -->
                <div class="form-actions">
                    <a href="{{ route('roles.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Save Role Context
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
