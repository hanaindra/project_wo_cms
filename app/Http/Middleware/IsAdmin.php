<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->ROLE ?? Auth::user()->role ?? null;

        if (strtolower($userRole) === 'admin') {
            return $next($request);
        }

        return redirect('/')->with('error', 'Anda tidak memiliki hak akses ke halaman Admin!');
    }
}
