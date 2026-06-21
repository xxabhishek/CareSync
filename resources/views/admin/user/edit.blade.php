@extends('layouts.structure')

@section('content')



    <div class="perm-wrapper">
        <div class="perm-container animate-fadeInUp">

            <!-- Header Section -->
            <div class="perm-header">
                <div class="header-content">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <div>
                            <h1 class="header-title">Edit User</h1>
                            <p class="header-subtitle">Update user account details and permissions.</p>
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
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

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
                            <p class="section-desc">Update the user's personal details.</p>

                            <div class="form-grid form-grid-2">
                                <!-- Full Name -->
                                <div class="form-group form-grid-full">
                                    <label for="name" class="form-label">
                                        Full Name <span class="required">*</span>
                                    </label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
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
                                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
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
                            <p class="section-desc">Update the user's system role.</p>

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
                                            @php
                                                $selected = false;
                                                if (old('role')) {
                                                    $selected = old('role') == $role->name;
                                                } elseif (isset($userRole)) {
                                                    $selected = $userRole == $role->name;
                                                }
                                            @endphp
                                            <option value="{{ $role->name }}" {{ $selected ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group" id="doctorAssignSection"
                                    style="{{ in_array($userRole, ['Assistant', 'Receptionist']) ? '' : 'display:none;' }}">

                                    <label class="form-label">
                                        Assign Doctor <span class="required">*</span>
                                    </label>

                                    <select name="assigned_doctor_id" class="form-select">

                                        <option value="">
                                            Select Doctor
                                        </option>

                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor->id }}" {{ old('assigned_doctor_id', $user->assigned_doctor_id) == $doctor->id ? 'selected' : '' }}>
                                                {{ $doctor->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <!-- Display Current Role (Read-only) + Description -->
                                <div class="form-group">
                                    <label class="form-label">Current Role</label>
                                    <div class="current-role-box">
                                        @php
                                            $currentRole = $user->getRoleNames()->first() ?? 'No Role Assigned';
                                            $roleDescriptions = [
                                                'Super Admin' => 'Full system access with all permissions',
                                                'Clinic Admin' => 'Full clinic management with user management',
                                                'Doctor' => 'Patient care, consultations, prescriptions, and follow-ups',
                                                'Assistant' => 'Patient registration, appointments, and billing support'
                                            ];
                                            $currentRoleDisplay = ucfirst($currentRole);
                                            $currentDescription = $roleDescriptions[$currentRoleDisplay] ?? 'No description available';
                                        @endphp
                                        <div style="display:flex;flex-direction:column;gap:4px;width:100%;">
                                            <span style="font-weight:700;color:#0f172a;">{{ $currentRoleDisplay }}</span>
                                            <span
                                                style="font-weight:400;color:#64748b;font-size:0.85rem;">{{ $currentDescription }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- New Role Description Preview -->
                            <div class="form-grid form-grid-2" style="margin-top: 8px;">
                                <div class="form-group form-grid-full">
                                    <label class="form-label">New Role Description Preview</label>
                                    <div class="role-description-box" id="roleDescriptionContainer">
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
                                <h3 class="section-title">Change Password</h3>
                            </div>
                            <p class="section-desc">Leave blank to keep the current password.</p>

                            <div class="form-grid form-grid-2">
                                <!-- Password -->
                                <div class="form-group">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" name="password" id="password"
                                        class="form-input @error('password') form-input-error @enderror"
                                        placeholder="Enter new password">
                                    @error('password')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-input" placeholder="Confirm new password">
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
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Update User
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
            const descriptionSpan = document.getElementById('roleDescription');

            const descriptions = {
                'Super Admin': 'Full system access with all permissions',
                'Clinic Admin': 'Full clinic management with user management',
                'Doctor': 'Patient care, consultations, prescriptions, and follow-ups',
                'Assistant': 'Patient registration, appointments, and billing support'
            };

            if (roleSelect) {
                roleSelect.addEventListener('change', function () {
                    const selectedRole = this.value;
                    descriptionSpan.textContent = descriptions[selectedRole] || 'Select a role to see description';
                });
            }
        });
    </script>

    <script>
        document.getElementById('role').addEventListener('change', function () {

            let role = this.value;
            let section = document.getElementById('doctorAssignSection');

            if (role === 'Assistant' || role === 'Receptionist') {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }

        });
    </script>

@endsection
