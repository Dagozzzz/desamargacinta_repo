<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Implementasi Bab 4.1 PRD, AK-05 & ERR-RBAC-01, ERR-RBAC-02: Role Middleware
class CheckUserRole
{
    /**
     * Menjaga akses route berdasarkan peran pengguna
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus masuk terlebih dahulu.',
            ], 401);
        }

        if (!in_array($user->role, $roles, true)) {
            // Respons khusus untuk peran kasir atau admin desa (AK-05, ERR-RBAC-01)
            $pesan = $user->isKasir()
                ? 'Halaman ini hanya untuk pemilik.'
                : 'Akses Anda hanya untuk melihat ringkasan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error_code' => 'ERR-RBAC-01',
                    'message' => $pesan,
                ], 403);
            }

            abort(403, $pesan);
        }

        return $next($request);
    }
}
