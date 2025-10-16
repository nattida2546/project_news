<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsDean
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'dean') {
            return $next($request);
        }
        return redirect('/')->with('error', 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้');
    }
}
