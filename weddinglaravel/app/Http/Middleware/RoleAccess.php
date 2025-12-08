<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next, String $roleName): Response
    {
        if (!Auth::check()) {
            return redirect()->route('client.login');
        }

        $user = Auth::user();

        if (!$user->roleGroup) {
             return redirect('/')->with('error', 'Akses ditolak: Peran pengguna tidak terdefinisi.');
        }

        if (strtolower($user->roleGroup->name) !== strtolower($roleName)) {
            return redirect('/')->with('error', 'Akses ditolak. Anda tidak memiliki izin.');
        }

        return $next($request);
    }
}
