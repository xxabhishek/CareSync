<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class HospitalController extends Controller
{

    public function showLoginForm($slug)
    {
        $hospital = Hospital::query()->where('slug', $slug)->firstOrFail();

        return view('auth.hospital-login', compact('hospital'));
    }

    public function login(Request $request, $slug)
    {
        $hospital = Hospital::query()->where('slug', $slug)->firstOrFail();

        if (Auth::attempt([
            'email'       => $request->email,
            'password'    => $request->password,
            'hospital_id' => $hospital->id,
        ])) {

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials',
        ]);
    }

    /**
     * Display a listing of hospitals.
     */
    public function index()
    {
        $hospitals = Hospital::with('doctors')
            ->latest()
            ->paginate(10);

        $doctors = User::role('Doctor')->get();

        return view(
            'admin.hospitals.index',
            compact('hospitals', 'doctors')
        );
    }

    /**
     * Show the form for creating a new hospital.
     */
    public function create()
    {
        return view('admin.hospitals.create');
    }

    /**
     * Store a newly created hospital in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:hospitals,name',
        ]);

        Hospital::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()
            ->route('hospitals.index')
            ->with('success', 'Hospital Created Successfully');
    }

    /**
     * Show the form for editing the specified hospital.
     */
    public function edit(Hospital $hospital)
    {
        return view('admin.hospitals.edit', compact('hospital'));
    }

    /**
     * Update the specified hospital in storage.
     */
    public function update(Request $request, Hospital $hospital)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:hospitals,name,' . $hospital->id,
        ]);

        $hospital->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()
            ->route('hospitals.index')
            ->with('success', 'Hospital Updated Successfully');
    }

    /**
     * Remove the specified hospital from storage.
     */
    public function destroy(Hospital $hospital)
    {
        // Detach all doctors first
        $hospital->doctors()->detach();
        $hospital->delete($hospital);

        return redirect()
            ->route('hospitals.index')
            ->with('success', 'Hospital Deleted Successfully');
    }

    /**
     * Show the form for assigning doctors to a hospital.
     * Only shows users with the "Doctor" role.
     */
    public function assignDoctors($id)
    {
        $hospital = Hospital::with('doctors')->findOrFail($id);

        // Get all users with the "Doctor" role
        $doctorRole = Role::where('name', 'Doctor')->first();

        if ($doctorRole) {
            $doctors = User::role('Doctor')->get();
        } else {
            $doctors = collect();
        }

        // Get already assigned doctor IDs
        $assignedDoctors = $hospital->doctors->pluck('id')->toArray();

        return view('admin.hospitals.assign-doctors', compact('hospital', 'doctors', 'assignedDoctors'));
    }

    /**
     * Save doctor assignments for a hospital.
     * FIXED: Changed parameter from Hospital $hospital to $id
     */
    public function saveDoctorAssignments(Request $request, $id)
    {
        // Find the hospital by ID
        $hospital = Hospital::findOrFail($id);

        // Sync the doctors
        $hospital->doctors()->sync($request->doctor_ids ?? []);

        return redirect()
            ->route('hospitals.index')
            ->with('success', 'Doctors assigned successfully.');
    }
}
