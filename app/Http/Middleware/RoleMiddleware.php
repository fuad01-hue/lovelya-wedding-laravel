<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu untuk mengakses sistem.');
        }

        if (!in_array($user->peran, $roles, true)) {
            return redirect()->route('dashboard')->with('danger', 'Akses ditolak: Peran Anda (' . $user->peran . ') tidak memiliki izin untuk halaman atau tindakan tersebut.');
        }

        return $next($request);
    }
}
