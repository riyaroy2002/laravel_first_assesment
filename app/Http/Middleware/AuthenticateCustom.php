<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AuthenticateCustom
{
    public function handle(Request $request, Closure $next)
    {
        if (! session()->has('user_id')) {
            return redirect()->route('login');
        }

        $user = User::find(session('user_id'));
        if ($user) {
            view()->share('auth_user', $user);
        }

        return $next($request);
    }
}
