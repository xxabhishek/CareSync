<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\User;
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

        $user = User::query()->where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        // Doctor must login via hospital URL
        // Doctor & Assistant must login via hospital URL
        if (
            $user->hasRole('Doctor') ||
            $user->hasRole('Assistant') ||
            $user->hasRole('Receptionist')
        ) {

            if (! $request->filled('slug')) {
                return back()->withErrors([
                    'email' => 'Please login using your hospital login URL.',
                ]);
            }

            $urlHospital = Hospital::query()->where('slug', $request->slug)->first();

            if (! $urlHospital) {
                return back()->withErrors([
                    'email' => 'Invalid hospital login URL.',
                ]);
            }

            $assignedHospital = $user->hospitals()->first();

            if (! $assignedHospital) {
                return back()->withErrors([
                    'email' => 'No hospital assigned to your account.',
                ]);
            }

            if ($assignedHospital->slug !== $request->slug) {
                return back()->withErrors([
                    'email' => 'You are not allowed to login to this hospital.',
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

        if (
            $user->hasRole('Doctor') ||
            $user->hasRole('Assistant') ||
            $user->hasRole('Receptionist')
        ) {

            $hospital = $user->hospitals()->first();

            if ($hospital) {
                return redirect()->route(
                    'hospital.dashboard',
                    ['slug' => $hospital->slug]
                );
            }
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
