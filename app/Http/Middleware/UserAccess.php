<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user login
        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        $user = Auth::user();

        // Cek apakah role adalah 'supervisor'
        if ($user->role === 'customer') {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
