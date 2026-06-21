<?php
namespace App\Http\Middleware;

use App\Models\Hospital;
use Closure;
use Illuminate\Http\Request;

class CheckHospitalAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect('/');
        }

        if ($user->hasRole('Super Admin')) {
            return $next($request);
        }

        $slug = $request->route('slug');

        if (! $slug) {
            abort(403);
        }

        $hospital = Hospital::where('slug', $slug)->first();

        if (! $hospital || $user->hospital_id != $hospital->id) {
            abort(403);
        }

        return $next($request);
    }
}
