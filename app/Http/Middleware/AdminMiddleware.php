<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $userId = session('user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user || ! $user->is_admin) {
            abort(403, 'Forbidden - Admins only');
        }

        view()->share('auth_user', $user);

        return $next($request);
    }
}
