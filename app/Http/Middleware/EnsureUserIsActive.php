<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = match ($user->status) {
                'pending' => 'Akun Anda masih menunggu persetujuan admin.',
                'rejected' => 'Pendaftaran akun Anda ditolak oleh admin.' . ($user->rejection_reason ? ' Alasan: ' . $user->rejection_reason : ''),
                'inactive' => 'Akun Anda sedang dinonaktifkan oleh admin. Silakan hubungi administrator.',
                default => 'Status akun Anda tidak aktif.',
            };

            return redirect()->route('login')->with('error', $message);
        }

        return $next($request);
    }
}
