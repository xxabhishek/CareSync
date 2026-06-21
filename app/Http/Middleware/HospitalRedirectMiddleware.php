<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HospitalRedirectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (
            $user &&
            $user->hasRole('Doctor') &&
            ! str_contains($request->path(), 'hospital/')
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
