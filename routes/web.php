<?php

use App\Http\Controllers\Admin\HospitalController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/hospital/{slug}', function ($slug) {
    return view('auth.login', compact('slug'));
})->name('hospital.login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'hospital.redirect'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/hospital/{slug}/dashboard', function ($slug) {
    return view('dashboard', compact('slug'));
})->middleware('auth')->name('hospital.dashboard');

Route::resource('roles', RoleController::class);
Route::resource('permissions', PermissionController::class);
Route::resource('patients', PatientController::class);
Route::resource('hospitals', HospitalController::class);
Route::resource('users', UserController::class);
Route::resource('hospitals', HospitalController::class);
Route::get('hospitals/{id}/assign-doctors', [HospitalController::class, 'assignDoctors'])->name('hospitals.assign-doctors');
Route::post('hospitals/{id}/assign-doctors', [HospitalController::class, 'saveDoctorAssignments'])->name('hospitals.save-doctors');

require __DIR__ . '/auth.php';
