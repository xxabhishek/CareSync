<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HospitalRedirectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (
            $user &&
            (
                $user->hasRole('Doctor') ||
                $user->hasRole('Assistant') ||
                $user->hasRole('Receptionist')
            )
            && ! str_contains($request->path(), 'hospital/')
        ) {

            $hospital = $user->hospitals()->first();

            if ($hospital) {
                return redirect()->route(
                    'hospital.dashboard',
                    ['slug' => $hospital->slug]
                );
            }
        }

        return $next($request);
    }
}
