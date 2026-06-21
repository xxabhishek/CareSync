@extends('layouts.structure')

@section('content')

    <style>
        /* ============================================
               USER CREATE PAGE - COMPLETE STYLES
               ============================================ */

        /* ---------- WRAPPER ---------- */
        .perm-wrapper {
            width: 100%;
            min-height: calc(100vh - 80px);
            padding: 32px;
            background: #f5f7fb;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .perm-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* ---------- ANIMATIONS ---------- */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* ---------- HEADER ---------- */
        .perm-header {
            background: #ffffff;
            border-radius: 24px;
            padding: 24px 32px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
        }

        .header-content {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            background: rgba(8, 145, 178, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(8, 145, 178, 1);
        }

        .header-icon svg {
            width: 24px;
            height: 24px;
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .header-subtitle {
            font-size: 0.875rem;
            color: #475569;
            margin-top: 2px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
            padding: 8px 16px;
            background: #f1f5f9;
            border-radius: 40px;
            border: 1px solid #e2e8f0;
        }

        .btn-back:hover {
            color: rgba(8, 145, 178, 1);
            background: #e2e8f0;
        }

        .btn-back svg {
            width: 18px;
            height: 18px;
        }

        /* ---------- ALERTS ---------- */
        .alert-success {
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-left: 4px solid #0d9488;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success svg {
            width: 20px;
            height: 20px;
            color: #0d9488;
            flex-shrink: 0;
        }

        .alert-success span {
            color: #115e59;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            cursor: pointer;
            color: #0f172a;
            padding: 4px;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .alert-close:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        .alert-close svg {
            width: 16px;
            height: 16px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .alert-error svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .alert-error .error-text {
            color: #991b1b;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .alert-error ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .alert-error ul li {
            padding: 2px 0;
        }

        /* ---------- FORM CARD ---------- */
        .perm-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .form-body {
            padding: 32px 40px;
        }

        /* ---------- FORM SECTIONS ---------- */
        .form-section {
            margin-bottom: 28px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
        }

        .section-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }

        .section-icon svg {
            width: 18px;
            height: 18px;
        }

        .section-icon-indigo {
            background: #4f46e5;
        }

        .section-icon-emerald {
            background: #0d9488;
        }

        .section-icon-purple {
            background: #7c3aed;
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
        }

        .section-desc {
            font-size: 0.875rem;
            color: #475569;
            margin-bottom: 16px;
            padding-left: 48px;
        }

        .form-divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 28px 0;
        }

        /* ---------- FORM GRID ---------- */
        .form-grid {
            display: grid;
            gap: 20px;
        }

        .form-grid-2 {
            grid-template-columns: 1fr 1fr;
        }

        .form-grid-full {
            grid-column: 1 / -1;
        }

        /* ---------- FORM GROUPS ---------- */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
        }

        .required {
            color: #ef4444;
        }

        .required-text {
            color: #ef4444;
            font-weight: 700;
        }

        /* ---------- FORM INPUTS ---------- */
        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            color: #0f172a;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            outline: none;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-input:focus {
            border-color: rgba(8, 145, 178, 1);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.15);
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input-error {
            border-color: #ef4444 !important;
        }

        .form-input-error:focus {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15) !important;
        }

        .form-error {
            color: #ef4444;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 4px;
        }

        /* ---------- FORM SELECT ---------- */
        .form-select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.95rem;
            background: #ffffff;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
            font-family: inherit;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 1rem center;
            background-repeat: no-repeat;
            background-size: 1.25rem;
            padding-right: 2.5rem;
        }

        .form-select:focus {
            border-color: rgba(8, 145, 178, 1);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.15);
        }

        .form-select-error {
            border-color: #ef4444 !important;
        }

        .form-select-error:focus {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15) !important;
        }

        /* ---------- ROLE DESCRIPTION ---------- */
        .role-description-box {
            padding: 0.7rem 1rem;
            background: #f8fafc;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-size: 0.9rem;
            min-height: 46px;
            display: flex;
            align-items: center;
        }

        /* ---------- FORM FOOTER ---------- */
        .form-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            padding: 20px 40px 32px 40px;
            border-top: 1px solid #e2e8f0;
            background: #fafbfc;
        }

        .footer-hint {
            font-size: 0.8rem;
            color: #64748b;
        }

        .footer-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ---------- BUTTONS ---------- */
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.8rem 1.75rem;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 40px;
            text-decoration: none;
            transition: background 0.2s ease;
            border: 1px solid #e2e8f0;
            cursor: pointer;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.8rem 2rem;
            background-color: rgba(8, 145, 178, 1);
            color: white;
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 40px;
            transition: all 0.25s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(8, 145, 178, 0.1);
        }

        .btn-submit:hover {
            background-color: rgba(8, 145, 178, 0.9);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
        }

        .btn-submit svg {
            width: 18px;
            height: 18px;
        }

        /* ---------- FOOTER ---------- */
        .perm-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 768px) {
            .perm-wrapper {
                padding: 16px;
            }

            .perm-header {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-left {
                width: 100%;
            }

            .header-title {
                font-size: 1.2rem;
            }

            .form-body {
                padding: 24px 20px;
            }

            .form-footer {
                padding: 16px 20px 24px 20px;
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }

            .footer-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn-cancel,
            .btn-submit {
                width: 100%;
                justify-content: center;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .section-desc {
                padding-left: 0;
            }

            .form-section {
                margin-bottom: 20px;
            }

            .form-divider {
                margin: 20px 0;
            }
        }

        @media (max-width: 480px) {
            .perm-wrapper {
                padding: 12px;
            }

            .perm-header {
                padding: 16px;
            }

            .header-icon {
                width: 40px;
                height: 40px;
            }

            .header-title {
                font-size: 1rem;
            }

            .form-body {
                padding: 16px;
            }
        }
    </style>

    <div class="perm-wrapper">
        <div class="perm-container animate-fadeInUp">

            <!-- Header Section -->
            <div class="perm-header">
                <div class="header-content">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="header-title">Create New User</h1>
                            <p class="header-subtitle">Add a new user account to the system with appropriate permissions.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('users.index') }}" class="btn-back">
                        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Back to Users
                    </a>
                </div>
            </div>

            <!-- Success/Error Feedback Notice -->
            @if(session('success'))
                <div class="alert-success" id="successAlert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span>{{ session('success') }}</span>
                    <button class="alert-close" onclick="document.getElementById('successAlert').style.display='none'">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="12"></line>
                        </svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="error-text">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div class="error-text">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Form Card -->
            <div class="perm-card">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="form-body">

                        <!-- Personal Information -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon section-icon-indigo">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        <path d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="section-title">Personal Information</h3>
                            </div>
                            <p class="section-desc">Enter the user's basic personal details.</p>

                            <div class="form-grid form-grid-2">
                                <!-- Full Name -->
                                <div class="form-group form-grid-full">
                                    <label for="name" class="form-label">
                                        Full Name <span class="required">*</span>
                                    </label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        class="form-input @error('name') form-input-error @enderror"
                                        placeholder="Enter full name" required>
                                    @error('name')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group form-grid-full">
                                    <label for="email" class="form-label">
                                        Email Address <span class="required">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                        class="form-input @error('email') form-input-error @enderror"
                                        placeholder="user@example.com" required>
                                    @error('email')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="form-divider">

                        <!-- Role Assignment -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon section-icon-emerald">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="section-title">Role & Permissions</h3>
                            </div>
                            <p class="section-desc">Assign the user's system role.</p>

                            <div class="form-grid form-grid-2">
                                <!-- Role Dropdown from Database -->
                                <div class="form-group">
                                    <label for="role" class="form-label">
                                        User Role <span class="required">*</span>
                                    </label>
                                    <select name="role" id="role"
                                        class="form-select @error('role') form-select-error @enderror" required>
                                        <option value="">Select a role...</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group" id="doctorAssignmentSection" style="display:none;">
                                    <label class="form-label">
                                        Assign Doctor <span class="required">*</span>
                                    </label>

                                    <select name="assigned_doctor_id" id="assigned_doctor_id" class="form-select">
                                        <option value="">Select Doctor</option>

                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor->id }}" {{ old('assigned_doctor_id') == $doctor->id ? 'selected' : '' }}>
                                                {{ $doctor->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('assigned_doctor_id')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Show Role Description -->
                                <div class="form-group">
                                    <label class="form-label">Role Description</label>
                                    <div class="role-description-box">
                                        @php
                                            $roleDescriptions = [
                                                'Super Admin' => 'Full system access with all permissions',
                                                'Clinic Admin' => 'Full clinic management with user management',
                                                'Doctor' => 'Patient care, consultations, prescriptions, and follow-ups',
                                                'Assistant' => 'Patient registration, appointments, and billing support'
                                            ];
                                        @endphp
                                        <span
                                            id="roleDescription">{{ old('role') ? ($roleDescriptions[old('role')] ?? 'Select a role to see description') : 'Select a role to see description' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="form-divider">

                        <!-- Password -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon section-icon-purple">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0110 0v4"></path>
                                    </svg>
                                </div>
                                <h3 class="section-title">Password Settings</h3>
                            </div>
                            <p class="section-desc">Set a password for the user account.</p>

                            <div class="form-grid form-grid-2">
                                <!-- Password -->
                                <div class="form-group">
                                    <label for="password" class="form-label">
                                        Password <span class="required">*</span>
                                    </label>
                                    <input type="password" name="password" id="password"
                                        class="form-input @error('password') form-input-error @enderror"
                                        placeholder="Enter password" required>
                                    @error('password')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">
                                        Confirm Password <span class="required">*</span>
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-input" placeholder="Confirm password" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="form-footer">
                        <div class="footer-hint">
                            <span class="required-text">*</span> Required fields
                        </div>
                        <div class="footer-actions">
                            <a href="{{ route('users.index') }}" class="btn-cancel">
                                Cancel
                            </a>
                            <button type="submit" class="btn-submit">
                                <svg fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                Create User
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="perm-footer">
                CareSync Platform Control Engine • All user operations are logged and audited.
            </div>
        </div>
    </div>

    <!-- Auto dismiss status banners -->
    <script>
        setTimeout(function () {
            let alert = document.getElementById('successAlert');
            if (alert) {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.style.display = 'none', 300);
            }
        }, 5000);

        // Role Description Update
        document.addEventListener('DOMContentLoaded', function () {

            const roleSelect = document.getElementById('role');
            const doctorSection = document.getElementById('doctorAssignmentSection');

            const descriptions = {
                'Super Admin': 'Full system access with all permissions',
                'Clinic Admin': 'Full clinic management with user management',
                'Doctor': 'Patient care, consultations, prescriptions, and follow-ups',
                'Assistant': 'Patient registration, appointments, and billing support',
                'Receptionist': 'Appointment scheduling and patient management'
            };

            function toggleDoctorDropdown() {

                const role = roleSelect.value;

                if (
                    role === 'Assistant' ||
                    role === 'Receptionist'
                ) {
                    doctorSection.style.display = 'block';
                } else {
                    doctorSection.style.display = 'none';
                }

                document.getElementById('roleDescription').textContent =
                    descriptions[role] ||
                    'Select a role to see description';
            }

            toggleDoctorDropdown();

            roleSelect.addEventListener('change', toggleDoctorDropdown);
        });
    </script>

@endsection
