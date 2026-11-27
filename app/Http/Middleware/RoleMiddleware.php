<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response
    {
        if (!Auth::check()) {
            return redirect()->route('role.login', [
                'role' => $role
            ]);
        }

        if (!Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home');
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
