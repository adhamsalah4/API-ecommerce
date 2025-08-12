<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSomething
{

       public function handle(Request $request, Closure $next)
    {
       if (Auth::check()) {
        $role = Auth::user()->role;

        if ($role == 'admin') {
            return $next($request);
        } elseif ($role == 'user' && !$request->routeIs('Welcomepage')) {
            return redirect()->route('Welcomepage');
        }
         return $next($request);
    }
     return redirect()->route('login');
}
}
