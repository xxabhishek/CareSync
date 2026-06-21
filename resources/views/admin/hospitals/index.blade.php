@extends('layouts.structure')

@section('content')

<div class="w-full min-h-screen p-6 cs-canvas">
    <div class="max-w-7xl mx-auto space-y-4">

        <!-- Header -->
        <div class="role-header">
            <div class="header-content">
                <div class="header-left">
                    <div class="header-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="header-title">Hospital Management</h1>
                    </div>
                </div>
                <a href="{{ route('hospitals.create') }}" class="btn-add">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add Hospital
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div id="successAlert" class="bg-emerald-50 border-l-4 border-emerald-500 rounded-xl p-4 flex items-center justify-between shadow-sm animate-fadeInUp">
                <div class="flex items-center gap-3">
                    <div class="p-1 bg-emerald-100 rounded-full">
                        <svg class="text-emerald-600" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-emerald-800">{{ session('success') }}</span>
                </div>
                <button onclick="this.closest('#successAlert').style.display='none'" class="text-emerald-600 hover:text-emerald-800 transition p-1 rounded hover:bg-emerald-100">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="12"></line>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div id="errorAlert" class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 flex items-center justify-between shadow-sm animate-fadeInUp">
                <div class="flex items-center gap-3">
                    <div class="p-1 bg-red-100 rounded-full">
                        <svg class="text-red-600" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-red-800">{{ session('error') }}</span>
                </div>
                <button onclick="this.closest('#errorAlert').style.display='none'" class="text-red-600 hover:text-red-800 transition p-1 rounded hover:bg-red-100">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="12"></line>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Table -->
        <div class="cs-card overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-gray-50/80">
                            <th class="px-6 py-4 w-16 text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Hospital Name</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Slug</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Doctors</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Created On</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($hospitals as $hospital)
                            <tr class="hover:bg-gray-50/70 transition duration-150 group">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-400">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                                        {{ $hospital->name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    <span class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $hospital->slug }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-cyan-50 text-cyan-700 rounded-full">
                                        👨‍⚕️ {{ $hospital->doctors->count() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        {{ $hospital->created_at?->format('d M Y') ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-1.5 flex-wrap">
                                        <!-- Edit Button -->
                                        <a href="{{ route('hospitals.edit', $hospital->id) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-gray-600 bg-white border border-gray-300 rounded-lg hover:border-indigo-400 hover:text-indigo-600 hover:bg-indigo-50 transition duration-200">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            Edit
                                        </a>

                                        <!-- Assign Doctor Button -->
                                        <button
                                            onclick="openDoctorModal('{{ $hospital->id }}')"
                                            class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition duration-200 flex items-center gap-1">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                                                <circle cx="8.5" cy="7" r="4"></circle>
                                                <line x1="20" y1="8" x2="20" y2="14"></line>
                                                <line x1="23" y1="11" x2="17" y2="11"></line>
                                            </svg>
                                            Assign Doctors
                                        </button>

                                        <!-- Delete Button -->
                                        <button onclick="openDeleteModal('{{ $hospital->name }}', '{{ route('hospitals.destroy', $hospital->id) }}')"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-gray-500 bg-white border border-gray-300 rounded-lg hover:border-red-400 hover:text-red-600 hover:bg-red-50 transition duration-200">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-16">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="p-4 bg-gray-100 rounded-full">
                                            <svg width="32" height="32" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18Z"></path>
                                                <path d="M10 9h4M10 13h4M10 17h4"></path>
                                            </svg>
                                        </div>
                                        <span class="text-gray-400 font-medium">No hospitals found</span>
                                        <a href="{{ route('hospitals.create') }}" class="text-cyan-600 hover:text-cyan-700 text-sm font-medium">
                                            Click here to add your first hospital
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($hospitals->hasPages())
                <div class="bg-gray-50/80 border-t border-gray-200 px-6 py-4">
                    {{ $hospitals->links() }}
                </div>
            @endif
        </div>

    </div>
</div>

<!-- ============================================ -->
<!-- DELETE MODAL -->
<!-- ============================================ -->
<div id="deleteModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-[420px] max-w-[92%] shadow-2xl transform transition-all duration-200">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="p-1.5 bg-red-50 rounded-full">
                    <svg width="20" height="20" fill="none" stroke="#ef4444" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Delete Hospital</h3>
            </div>
            <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600 transition rounded-full hover:bg-gray-100 p-1">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="12"></line>
                </svg>
            </button>
        </div>

        <div class="pt-4">
            <div class="bg-red-50 border border-red-100 rounded-xl p-4 flex gap-3 text-red-800 text-sm leading-relaxed">
                <svg class="flex-shrink-0 mt-0.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    Are you sure you want to delete <strong id="deleteHospitalName" class="text-red-900"></strong>? This cannot be undone.
                </div>
            </div>

            <form id="deleteForm" method="POST" class="mt-5">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="px-5 py-2 cs-btn-secondary text-xs font-bold rounded-lg border border-slate-200">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg shadow-sm transition">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- ASSIGN DOCTOR MODAL - Enhanced Design -->
<!-- ============================================ -->
<div id="doctorModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-[500px] max-w-[94%] shadow-2xl transform transition-all duration-200">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="p-1.5 bg-indigo-50 rounded-full">
                    <svg width="20" height="20" fill="none" stroke="#4f46e5" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Assign Doctors</h3>
                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-medium">Select</span>
            </div>
            <button onclick="closeDoctorModal()" class="text-gray-400 hover:text-gray-600 transition rounded-full hover:bg-gray-100 p-1">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="12"></line>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="doctorForm" method="POST" action="">
            @csrf

            <div class="mt-4">
                <p class="text-xs text-gray-500 mb-3 flex items-center gap-1.5">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="12" x2="12" y2="16"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    Choose one or more doctors to assign to this hospital.
                </p>

                <div class="bg-gray-50/70 rounded-xl p-2 border border-gray-200 max-h-64 overflow-y-auto space-y-1">
                    @forelse($doctors as $doctor)
                        <label class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white transition cursor-pointer group">
                            <input
                                type="checkbox"
                                name="doctor_ids[]"
                                value="{{ $doctor->id }}"
                                class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 focus:ring-2 transition"
                            />
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 text-xs font-bold">
                                    {{ strtoupper(substr($doctor->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-800">{{ $doctor->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $doctor->specialty ?? 'General' }}</div>
                                </div>
                            </div>
                            @if($hospital->doctors->contains($doctor->id))
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">Already assigned</span>
                            @endif
                        </label>
                    @empty
                        <div class="text-center py-8 text-gray-400">
                            <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" class="mx-auto mb-2">
                                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 00-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 010 7.75"></path>
                            </svg>
                            <p class="text-sm">No doctors available</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-4">
                <button
                    type="button"
                    onclick="closeDoctorModal()"
                    class="px-5 py-2 text-xs font-bold text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-200">
                    Cancel
                </button>
                <button type="submit"
                            class="px-6 py-2.5 cs-btn-primary text-sm font-bold rounded-lg shadow-sm hover:shadow-md transition">
                        <svg width="16" height="16" class="inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Assign Doctor
                    </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- JAVASCRIPT -->
<!-- ============================================ -->
<script>
    // ===== DELETE MODAL FUNCTIONS =====
    function openDeleteModal(name, url) {
        document.getElementById('deleteHospitalName').innerText = name;
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close delete modal on backdrop click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    // ===== ASSIGN DOCTOR MODAL FUNCTIONS =====
    function openDoctorModal(hospitalId) {
        // Set the form action dynamically
        const form = document.getElementById('doctorForm');
        if (form) {
            form.action = '/hospitals/' + hospitalId + '/assign-doctors';
        }

        // Show modal
        const modal = document.getElementById('doctorModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDoctorModal() {
        const modal = document.getElementById('doctorModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Close doctor modal on backdrop click
    document.getElementById('doctorModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDoctorModal();
        }
    });

    // ===== KEYBOARD SHORTCUTS =====
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
            closeDoctorModal();
        }
    });

    // ===== AUTO DISMISS ALERTS =====
    setTimeout(function() {
        const success = document.getElementById('successAlert');
        if (success) {
            success.style.transition = 'opacity 0.4s ease';
            success.style.opacity = '0';
            setTimeout(() => success.style.display = 'none', 400);
        }
        const error = document.getElementById('errorAlert');
        if (error) {
            error.style.transition = 'opacity 0.4s ease';
            error.style.opacity = '0';
            setTimeout(() => error.style.display = 'none', 400);
        }
    }, 5000);
</script>

@endsection
