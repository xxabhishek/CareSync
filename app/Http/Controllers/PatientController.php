<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    //
    public function index()
{
    $patients = Patient::query()->latest()->paginate(10);

    return view(
        'admin.patients.index',
        compact('patients')
    );
}
public function create()
{
    return view('admin.patients.create');
}
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'age' => 'required|integer',
        'gender' => 'required',
        'mobile_no' => 'required',
        'weight' => 'required',
        'height' => 'required',
        'doctor' => 'required',
        'visit_date' => 'required|date',
    ]);

    Patient::create([

        'patient_id' => 'PAT'.str_pad(
            Patient::count() + 1,
            5,
            '0',
            STR_PAD_LEFT
        ),

        'name' => $request->name,
        'age' => $request->age,
        'gender' => $request->gender,
        'mobile_no' => $request->mobile_no,
        'weight' => $request->weight,
        'height' => $request->height,

        'blood_group' => $request->blood_group, // optional
        'doctor' => $request->doctor,
        'visit_date' => $request->visit_date,

        'reason_for_visit' => $request->reason_for_visit, // optional
        'bp' => $request->bp, // optional
        'temperature' => $request->temperature, // optional

        'notes' => $request->notes,
    ]);

    return redirect()
        ->route('patients.index')
        ->with('success', 'Patient Created Successfully');
}

public function update(Request $request, Patient $patient)
{
    $patient->update($request->all());

    return redirect()
        ->route('patients.index')
        ->with('success','Patient Updated Successfully');
}

}
