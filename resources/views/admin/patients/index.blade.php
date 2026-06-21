@extends('layouts.structure')

@section('content')

    <div class="w-full min-h-screen p-6 cs-canvas">
        <div class="max-w-7xl mx-auto space-y-4">

            <div
                class="cs-header p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="p-2.5 bg-cyan-50 text-cyan-600 rounded-xl">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 tracking-tight">Patient Management</h1>
                        <p class="text-xs text-gray-500">View, track, and coordinate comprehensive clinical dataset indexes.
                        </p>
                    </div>
                </div>
                <a href="{{ route('patients.create') }}"
                    class="inline-flex items-center gap-2 cs-btn-primary font-semibold px-5 py-2.5 rounded-full text-xs shadow-sm">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add Patient Profile
                </a>
            </div>

            @if(session('success'))
                <div id="successAlert"
                    class="bg-emerald-50 border-l-4 border-emerald-600 rounded-xl p-4 flex items-center gap-3 transition duration-300 shadow-sm">
                    <svg class="text-emerald-600" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span class="text-sm font-semibold text-emerald-800">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div id="errorAlert"
                    class="bg-red-50 border-l-4 border-red-600 rounded-xl p-4 flex items-center gap-3 transition duration-300 shadow-sm">
                    <svg class="text-red-600" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="text-sm font-semibold text-red-800">{{ session('error') }}</span>
                </div>
            @endif

            <div class="cs-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm text-gray-600">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 cs-table-th">#</th>
                                <th class="px-6 py-4 cs-table-th">Patient ID</th>
                                <th class="px-6 py-4 cs-table-th">Patient Name</th>
                                <th class="px-6 py-4 cs-table-th">Age / Gender</th>
                                <th class="px-6 py-4 cs-table-th">Mobile</th>
                                <th class="px-6 py-4 cs-table-th">Doctor</th>
                                <th class="px-6 py-4 cs-table-th">Visit Date</th>
                                <th class="px-6 py-4 cs-table-th">Reason</th>
                                <th class="px-6 py-4 text-center cs-table-th">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($patients as $patient)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 font-mono font-bold">
                                        {{ $patient->patient_id }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold">
                                        {{ $patient->name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $patient->age }} Y / {{ $patient->gender }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $patient->mobile_no }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $patient->doctor }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ \Carbon\Carbon::parse($patient->visit_date)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ Str::limit($patient->reason_for_visit, 30) ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex justify-center gap-2">

                                            <a href="{{ route('patients.show', $patient->id) }}"
                                                class="px-3 py-1 text-xs rounded-lg border">
                                                View
                                            </a>

                                            <a href="{{ route('patients.edit', $patient->id) }}"
                                                class="px-3 py-1 text-xs rounded-lg border">
                                                Edit
                                            </a>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-8">
                                        No Patients Found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($patients->hasPages())
                    <div class="bg-gray-50 border-t border-gray-200 px-6 py-4">
                        {{ $patients->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deletePatientModal"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-50"
        onclick="closeModalOnOverlay(event)">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl transform scale-95 transition duration-200">
            <h3 class="text-lg font-bold text-gray-900">Remove Patient File</h3>
            <p class="text-sm text-gray-500 mt-1 mb-4">Are you sure you want to completely de-index this patient data block?
            </p>

            <div
                class="bg-red-50 border border-red-100 rounded-xl p-4 flex gap-3 text-red-800 text-sm leading-relaxed mb-5">
                <div class="font-medium">
                    <strong>Warning:</strong> Deleting <code id="delete_target_name"
                        class="bg-red-100 px-1.5 py-0.5 rounded font-bold text-red-900"></code> removes clinical history
                    indexes entirely. This operation cannot be undone.
                </div>
            </div>

            <form id="deletePatientForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex gap-3 justify-end">
                    <button type="button" class="px-4 py-2 cs-btn-secondary text-xs font-bold rounded-full"
                        onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-full shadow-sm transition">Confirm
                        Destruction</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(name, actionUrl) {
            document.getElementById('delete_target_name').innerText = name;
            document.getElementById('deletePatientForm').action = actionUrl;
            const modal = document.getElementById('deletePatientModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        document.addEventListener("keyup", function (e) {
            if (e.key === "Escape") closeDeleteModal();
        });

        function closeDeleteModal() {
            const modal = document.getElementById('deletePatientModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function closeModalOnOverlay(e) {
            if (e.target === document.getElementById('deletePatientModal')) closeDeleteModal();
        }

        // Auto-dismiss alerts after 4 seconds
        setTimeout(() => {
            const success = document.getElementById('successAlert');
            if (success) success.remove();
            const error = document.getElementById('errorAlert');
            if (error) error.remove();
        }, 4000);
    </script>
@endsection
