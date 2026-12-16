<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // <-- TAMBAH INI

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {  // <-- GUNA Auth::check() instead of auth()->check()
            return redirect('login');
        }
        
        if (Auth::user()->role !== 'super_admin') {  // <-- GUNA Auth::user()
            abort(403, 'Hanya Super Admin yang dibenarkan!');
        }
        
        return $next($request);
    }
}