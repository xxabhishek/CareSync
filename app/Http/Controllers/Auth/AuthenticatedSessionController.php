<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        // Doctor must login via hospital URL
        if ($user->hasRole('Doctor')) {

            if (! $request->filled('slug')) {
                return back()->withErrors([
                    'email' => 'Doctors must login using hospital URL.',
                ]);
            }

            $hospital = Hospital::where('slug', $request->slug)->first();

            // dd([
            //     'slug'             => $request->slug,
            //     'hospital'         => $hospital,
            //     'user'             => $user,
            //     'user_hospital_id' => $user->hospital_id ?? null,
            // ]);

            if (! $hospital) {
                return back()->withErrors([
                    'email' => 'Invalid hospital login URL.',
                ]);
            }

            $isAssigned = $user->hospitals()
                ->where('hospitals.id', $hospital->id)
                ->exists();

            if (! $isAssigned) {
                return back()->withErrors([
                    'email' => 'You are not assigned to this hospital.',
                ]);
            }

            $assigned = $user->hospitals()
                ->where('hospitals.id', $hospital->id)
                ->exists();

            if (! $assigned) {
                return back()->withErrors([
                    'email' => 'You are not assigned to this hospital.',
                ]);
            }
        }

        if (! Auth::attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        )) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        $request->session()->regenerate();

        if ($user->hasRole('Doctor')) {

            $hospital = $user->hospitals()->first();

            return redirect()->route(
                'hospital.dashboard',
                $hospital->slug
            );
        }

        return redirect()->route('dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
