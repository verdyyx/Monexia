<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'pending');
        if (! in_array($tab, ['pending', 'rejected'], true)) {
            $tab = 'pending';
        }

        $search = trim((string) $request->query('q', ''));

        $registrations = User::where('role', 'user')
            ->where('status', $tab)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $pendingCount = User::where('role', 'user')->where('status', 'pending')->count();
        $rejectedCount = User::where('role', 'user')->where('status', 'rejected')->count();

        return view('admin.registrations.index', compact(
            'registrations',
            'tab',
            'search',
            'pendingCount',
            'rejectedCount'
        ));
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Tidak dapat memproses akun administrator.');

        if ($user->status === 'active') {
            return back()->with('error', 'Akun ini sudah berstatus aktif.');
        }

        $user->update([
            'status' => 'active',
            'rejection_reason' => null,
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
        ]);

        AdminActivityLog::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'action' => 'approve',
            'description' => "Menyetujui pendaftaran akun {$user->name} ({$user->email}).",
        ]);

        return back()->with('success', "Pendaftaran {$user->name} berhasil disetujui. User kini dapat login ke Monexia.");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Tidak dapat memproses akun administrator.');

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'rejection_reason.max' => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        $reason = $validated['rejection_reason'] ?? null;

        $user->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_at' => null,
            'approved_by' => null,
        ]);

        $desc = "Menolak pendaftaran akun {$user->name} ({$user->email}).";
        if ($reason) {
            $desc .= " Alasan: {$reason}";
        }

        AdminActivityLog::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'action' => 'reject',
            'description' => $desc,
        ]);

        return back()->with('success', "Pendaftaran {$user->name} telah ditolak.");
    }
}
