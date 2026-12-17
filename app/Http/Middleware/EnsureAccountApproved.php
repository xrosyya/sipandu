<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAccountApproved
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->status !== 'approved') {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Akun belum disetujui atau tidak aktif.'], 403);
            }

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun belum disetujui atau tidak aktif.',
            ]);
        }

        return $next($request);
    }
}
