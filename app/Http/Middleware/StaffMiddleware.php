<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('login');
        }
        
        if (Auth::user()->role !== 'user' && Auth::user()->role !== 'staff') {
            abort(403, 'Hanya Staff yang dibenarkan!');
        }
        
        return $next($request);
    }
}