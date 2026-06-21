@extends('layouts.structure')

@section('content')

    <div class="w-full min-h-screen p-4 cs-canvas">
        <div class="max-w-5xl mx-auto space-y-3">


            <div class="cs-header p-3 flex justify-between items-center shadow-sm">
                <div class="flex items-center gap-2.5">
                    <div class="p-2 bg-cyan-50 text-cyan-600 rounded-lg">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900 tracking-tight">
                            Add Patient Record
                        </h1>
                        <p class="text-[11px] text-gray-500">
                            Register a new patient visit.
                        </p>
                    </div>
                </div>

                <a href="{{ route('patients.index') }}"
                    class="inline-flex px-3.5 py-1.5 cs-btn-secondary text-[11px] font-bold rounded-md border border-slate-200 no-underline">
                    Back
                </a>
            </div>

            <form action="{{ route('patients.store') }}" method="POST" class="cs-card p-5 space-y-5">

                @csrf

                <div class="space-y-2">
                    <h3 class="cs-section-title">Patient Information</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="cs-label">
                                Patient Name
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="name" value="{{ old('name') }}" class="cs-input" required>

                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="cs-label">
                                Age
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="number" name="age" value="{{ old('age') }}" class="cs-input" required>

                            @error('age')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="cs-label">
                                Gender
                                <span class="text-red-500">*</span>
                            </label>

                            <select name="gender" class="cs-input" required>
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>
                                <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>
                                    Other
                                </option>
                            </select>

                            @error('gender')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="cs-label">
                                Mobile No
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}" class="cs-input" required>

                            @error('mobile_no')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="cs-label">
                                Weight (Kg)
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="number" step="0.1" name="weight" value="{{ old('weight') }}" class="cs-input"
                                required>
                        </div>

                        <div>
                            <label class="cs-label">
                                Height (Cm)
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="number" step="0.1" name="height" value="{{ old('height') }}" class="cs-input"
                                required>
                        </div>

                        <div>
                            <label class="cs-label">Blood Group</label>

                            <select name="blood_group" class="cs-input">
                                <option value="">Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>

                        <div>
                            <label class="cs-label">
                                Doctor
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="doctor" value="{{ old('doctor') }}" class="cs-input" required>
                        </div>

                        <div>
                            <label class="cs-label">
                                Visit Date
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="date" name="visit_date" value="{{ old('visit_date', date('Y-m-d')) }}"
                                class="cs-input" required>
                        </div>

                        <div>
                            <label class="cs-label">BP</label>

                            <input type="text" name="bp" value="{{ old('bp') }}" class="cs-input" placeholder="120/80">
                        </div>

                        <div>
                            <label class="cs-label">Temperature (°F)</label>

                            <input type="number" step="0.1" name="temperature" value="{{ old('temperature') }}"
                                class="cs-input" placeholder="98.6">
                        </div>

                    </div>
                </div>

                <div>
                    <label class="cs-label">Reason For Visit</label>

                    <textarea name="reason_for_visit" rows="3" class="cs-input">{{ old('reason_for_visit') }}</textarea>
                </div>

                <div>
                    <label class="cs-label">Notes</label>

                    <textarea name="notes" rows="4" class="cs-input">{{ old('notes') }}</textarea>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">

                    <button type="reset"
                        class="px-4 py-1.5 cs-btn-secondary text-[11px] font-bold rounded-md border border-slate-200">
                        Reset
                    </button>

                    <button type="submit" class="px-5 py-1.5 cs-btn-primary text-[11px] font-bold rounded-md shadow-sm">
                        Save Patient
                    </button>

                </div>

            </form>
        </div>

    </div>

@endsection
