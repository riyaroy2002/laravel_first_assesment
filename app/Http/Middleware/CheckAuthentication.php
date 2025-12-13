<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAuthentication
{
    public function handle(Request $request, Closure $next)
    {   
        if (!Auth::check()){
            return redirect()->route('login');
        }
        
        return $next($request);
    }
}
