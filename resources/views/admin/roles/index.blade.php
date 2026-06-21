@extends('layouts.structure')

@section('content')


<div class="role-wrapper">
    <div class="role-container animate-fadeInUp">

        <!-- Header Matrix Section -->
        <div class="role-header">
            <div class="header-content">
                <div class="header-left">
                    <div class="header-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="header-title">Roles Management</h1>
                        <p class="header-subtitle">Configure system privilege vectors and associate credential matrices.</p>
                    </div>
                </div>
                <a href="{{ route('roles.create') }}" class="btn-add">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Create New Role
                </a>
            </div>
        </div>

        <!-- Feedback Alert Status Banner -->
        @if(session('success'))
        <div class="alert-success" id="successAlert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Main Workspace Table Block -->
        <div class="role-card">

            <!-- Utility Filter Tooling Panel -->
            <div class="filter-bar">
                <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">
                    Showing <span style="color: #0f172a; font-weight: 700;">{{ $roles->count() }}</span> structural role components
                </div>
                <div class="search-wrapper">
                    <svg class="search-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search system roles..." onkeyup="filterTable()">
                </div>
            </div>

            <!-- Table Block Element -->
            <div class="table-wrapper">
                <table class="role-table" id="rolesTable">
                    <thead>
                        <tr>
                            <th style="width: 100px;">Index</th>
                            <th>Role Designation</th>
                            <th>Guard Boundary</th>
                            <th style="text-align: right;">Action Configuration Controls</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr>
                            <td style="color: #94a3b8; font-weight: 600;">{{ $loop->iteration }}</td>
                            <td>
                                <div class="role-cell">
                                    <div class="role-avatar">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </div>
                                    <span class="role-name">{{ $role->name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="guard-badge">{{ $role->guard_name ?? 'web' }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <!-- Edit Trigger -->
                                    <button class="btn-edit" onclick="openEditModal({{ $role->id }}, '{{ $role->name }}', '{{ route('roles.update', $role->id) }}')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        <span>Edit Role</span>
                                    </button>

                                    <!-- Premium Custom Delete Trigger -->
                                    <button class="btn-delete" onclick="openDeleteModal('{{ $role->name }}', '{{ route('roles.destroy', $role->id) }}')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 48px; color: #64748b;">
                                No system architecture roles initialized. Create one to begin rule mappings.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     SAME PAGE EDIT MODAL CANVAS OVERLAY
     ============================================ -->
<div id="editRoleModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'editRoleModal')">
    <div class="modal-card">
        <div class="modal-header-group">
            <h3 class="modal-title">Modify Privilege Vector</h3>
            <p style="font-size: 0.85rem; color: #475569; margin-top: 4px;">Altering baseline scopes resets authorization states across child users.</p>
        </div>

        <form id="editRoleForm" method="POST">
            @csrf
            @method('PUT')

            <div class="input-group">
                <label class="input-label" for="modal_role_name">Role Designation Title</label>
                <div style="position: relative;">
                    <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; display: flex; align-items: center;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="name"
                        id="modal_role_name"
                        class="input-control"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="modal-buttons">
                <button type="button" class="btn-modal-cancel" onclick="closeEditModal()">Cancel Operations</button>
                <button type="submit" class="btn-modal-submit">Update Core Parameters</button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================
     SAME PAGE DELETE CONFIRMATION MODAL OVERLAY
     ============================================ -->
<div id="deleteRoleModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'deleteRoleModal')">
    <div class="modal-card">
        <div class="modal-header-group">
            <h3 class="modal-title">Revoke Role Access</h3>
            <p style="font-size: 0.85rem; color: #475569; margin-top: 4px;">Are you sure you want to delete this structural role mapping context?</p>
        </div>

        <div class="delete-warning-box">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink: 0;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <strong>Warning:</strong> Deleting the <code id="delete_target_name" style="background: rgba(153, 27, 27, 0.08); padding: 2px 6px; border-radius: 6px; font-weight: bold;"></code> role will completely sever all associated privilege states for any inherited users. This action cannot be reversed.
            </div>
        </div>

        <form id="deleteRoleForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="modal-buttons">
                <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel Framework</button>
                <button type="submit" class="btn-modal-delete">Confirm Destruction</button>
            </div>
        </form>
    </div>
</div>

<!-- Interface Logic JavaScript Engine -->
<script>
    // Realtime context filtering
    function filterTable() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toLowerCase();
        let table = document.getElementById('rolesTable');
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            let row = rows[i];
            let nameCell = row.getElementsByTagName('td')[1];
            if (nameCell) {
                let textValue = nameCell.textContent || nameCell.innerText;
                row.style.display = textValue.toLowerCase().includes(filter) ? '' : 'none';
            }
        }
    }

    // ============================================
    // EDIT MODAL CONTROLS
    // ============================================
    function openEditModal(id, name, actionUrl) {
        let modal = document.getElementById('editRoleModal');
        let inputField = document.getElementById('modal_role_name');
        let form = document.getElementById('editRoleForm');

        inputField.value = name;
        form.action = actionUrl;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeEditModal() {
        let modal = document.getElementById('editRoleModal');
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // ============================================
    // DELETE MODAL CONTROLS
    // ============================================
    function openDeleteModal(name, actionUrl) {
        let modal = document.getElementById('deleteRoleModal');
        let targetText = document.getElementById('delete_target_name');
        let form = document.getElementById('deleteRoleForm');

        targetText.innerText = name;
        form.action = actionUrl;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        let modal = document.getElementById('deleteRoleModal');
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Dynamic clean click-away overlay dismiss handler
    function closeModalOnOverlay(event, modalId) {
        if (event.target === document.getElementById(modalId)) {
            if (modalId === 'editRoleModal') closeEditModal();
            if (modalId === 'deleteRoleModal') closeDeleteModal();
        }
    }

    // Auto-dismiss notification banners
    setTimeout(function() {
        let alert = document.getElementById('successAlert');
        if (alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.style.display = 'none', 300);
        }
    }, 4000);
</script>

@endsection
