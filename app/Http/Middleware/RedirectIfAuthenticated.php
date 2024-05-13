<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $roles = Auth::user()->getRoleNames();
        
                if ($roles->contains('superadmin') || $roles->contains('admin') || $roles->contains('visualizacion')) {
                    return redirect(RouteServiceProvider::HOME);
                } else if ($roles->contains('cepreunu')){
                    return redirect(route('bulk-uploads.index'));
                } else if($roles->contains('personal-inscripcion')){
                    return redirect(route('deposits.index'));
                } else if($roles->contains('downloader')){
                    return redirect(route('historical.incoming_students.index'));
                }
                // return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
