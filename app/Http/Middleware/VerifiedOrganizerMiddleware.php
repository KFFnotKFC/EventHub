<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifiedOrganizerMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'organizer' && $user->is_active,
            403
        );

        if ($user->organizerProfile?->verification_status !== 'verified') {
            return redirect()
                ->route('organizer.dashboard')
                ->with('error', 'Organisasi Anda belum terverifikasi.');
        }

        return $next($request);
    }
}