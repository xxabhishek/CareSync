@extends('layouts.structure')

@section('content')


<div class="perm-wrapper">
    <div class="perm-container animate-fadeInUp">

        <!-- Header Section -->
        <div class="perm-header">
            <div class="header-content">
                <div class="header-left">
                    <div class="header-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="header-title">Permission Management</h1>
                        <p class="header-subtitle">Control and manage system authentication safeguards and clearance access rules</p>
                    </div>
                </div>
                <a href="{{ route('permissions.create') }}" class="btn-add">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add New Permission
                </a>
            </div>
        </div>

        <!-- Success Feedback Notice -->
        @if(session('success'))
        <div class="alert-success" id="successAlert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('successAlert').style.display='none'" style="margin-left: auto; background: none; border: none; cursor: pointer; color: #0f172a;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="12"></line>
                </svg>
            </button>
        </div>
        @endif

        <!-- Grid Container Content Block -->
        <div class="perm-card">

            <!-- Realtime Metrics Filter bar -->
            <div class="stats-bar">
                <div class="stats-group">
                    <div class="stat-item">
                        <span class="stat-label">Total Matrix Permissions</span>
                        <span class="stat-value">{{ $permissions->total() }}</span>
                    </div>
                    <div class="divider"></div>
                    <div class="stat-item">
                        <span class="stat-label">Active Guard Routes</span>
                        <span class="stat-value">{{ $permissions->pluck('guard_name')->unique()->count() }}</span>
                    </div>
                </div>
                <div class="search-wrapper">
                    <svg class="search-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search operational matrices..." onkeyup="filterTable()">
                </div>
            </div>

            <!-- Table Block element -->
            <div class="table-wrapper">
                <table class="perm-table" id="permissionTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Index</th>
                            <th>Permission Context</th>
                            <th>Guard Boundary</th>
                            <th style="text-align: right;">Action Control</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($permissions as $permission)
                        <tr class="table-row" data-name="{{ strtolower($permission->name) }}">
                            <td style="color: #94a3b8; font-weight: 600;">{{ $loop->iteration + ($permissions->currentPage() - 1) * $permissions->perPage() }}</td>
                            <td>
                                <div class="permission-cell">
                                    <div class="permission-avatar">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v2H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-1V6a4 4 0 00-4-4zm-2 6V6a2 2 0 114 0v2H8z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="permission-name">{{ $permission->name }}</div>
                                        <div class="permission-slug">{{ str_replace('_', ' ', ucfirst($permission->name)) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="guard-badge">{{ $permission->guard_name ?? 'web' }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('permissions.edit', $permission->id) }}" class="btn-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </a>
                                    <button class="btn-delete" onclick="openDeleteModal('{{ route('permissions.destroy', $permission->id) }}')">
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
                            <td colspan="4" class="empty-state">
                                <div class="empty-icon">
                                    <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                </div>
                                <div class="empty-title">No Clearances Discovered</div>
                                <div class="empty-text">Initialize workflow rulesets by generating your first standard access permission module.</div>
                                <a href="{{ route('permissions.create') }}" class="btn-add">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                    Create First Permission
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- System Pagination Matrix -->
            @if($permissions->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Displaying <strong>{{ $permissions->firstItem() }}</strong> – <strong>{{ $permissions->lastItem() }}</strong> of <strong>{{ $permissions->total() }}</strong> architecture matrices
                </div>
                <div class="pagination-links">
                    {{ $permissions->links() }}
                </div>
            </div>
            @endif
        </div>

        <!-- Footer Notice disclaimer -->
        <div class="perm-footer">
            CareSync Platform Control Engine • State mutations here override user token credentials instantly.
        </div>
    </div>
</div>

<!-- Modal Confirmation Elements -->
<div id="deleteModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
    <div class="modal-content">
        <div class="modal-icon">
            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <h3 class="modal-title">Revoke Permission Scope</h3>
        <p class="modal-text">Are you entirely positive you want to discard this access credential parameter? Downstream roles will shed this inherit rule immediately.</p>
        <div class="modal-buttons">
            <button class="modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-btn-confirm">Revoke Scope</button>
            </form>
        </div>
    </div>
</div>

<!-- Functional Interface Scripts Elements -->
<script>
    // Local matrix contextual filtering Engine
    function filterTable() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toLowerCase();
        let table = document.getElementById('permissionTable');
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            let row = rows[i];
            let nameCell = row.getElementsByTagName('td')[1];
            if (nameCell) {
                let textValue = nameCell.textContent || nameCell.innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    }

    // Modal Display Trigger Controller functions
    let deleteUrl = '';

    function openDeleteModal(url) {
        deleteUrl = url;
        let modal = document.getElementById('deleteModal');
        let form = document.getElementById('deleteForm');
        form.action = deleteUrl;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        let modal = document.getElementById('deleteModal');
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    function closeModalOnOverlay(event) {
        if (event.target === document.getElementById('deleteModal')) {
            closeDeleteModal();
        }
    }

    // Auto dismiss status banners
    setTimeout(function() {
        let alert = document.getElementById('successAlert');
        if (alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.style.display = 'none', 300);
        }
    }, 5000);
</script>

@endsection
