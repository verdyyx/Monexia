<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $allowedStatuses = ['all', 'pending', 'active', 'inactive', 'rejected'];
        if (! in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }

        $users = User::where('role', 'user')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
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

        $counts = [
            'all' => User::where('role', 'user')->count(),
            'active' => User::where('role', 'user')->where('status', 'active')->count(),
            'pending' => User::where('role', 'user')->where('status', 'pending')->count(),
            'inactive' => User::where('role', 'user')->where('status', 'inactive')->count(),
            'rejected' => User::where('role', 'user')->where('status', 'rejected')->count(),
        ];

        return view('admin.users.index', compact('users', 'search', 'status', 'counts'));
    }

    public function show(User $user): View
    {
        abort_if($user->isAdmin(), 403, 'Gunakan menu Profil Admin untuk mengelola akun administrator.');

        $user->load('approver:id,name');

        // Hanya mengambil log aktivitas administratif (BUKAN data keuangan user).
        $logs = AdminActivityLog::with('admin:id,name')
            ->where('target_user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.users.show', compact('user', 'logs'));
    }

    public function edit(User $user): View
    {
        abort_if($user->isAdmin(), 403, 'Gunakan menu Profil Admin untuk mengelola akun administrator.');

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Tidak dapat mengubah akun administrator dari menu ini.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'] ?? null,
        ]);

        AdminActivityLog::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'action' => 'edit_user',
            'description' => "Memperbarui data profil akun {$user->name} ({$user->email}).",
        ]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Tidak dapat menonaktifkan akun administrator.');

        if ($user->status === 'active') {
            $user->update(['status' => 'inactive']);
            $action = 'deactivate';
            $desc = "Menonaktifkan akun {$user->name} ({$user->email}).";
            $message = "Akun {$user->name} berhasil dinonaktifkan dan tidak dapat login.";
        } else {
            $user->update([
                'status' => 'active',
                'rejection_reason' => null,
                'approved_at' => $user->approved_at ?? now(),
                'approved_by' => $user->approved_by ?? $request->user()->id,
            ]);
            $action = 'activate';
            $desc = "Mengaktifkan kembali akun {$user->name} ({$user->email}).";
            $message = "Akun {$user->name} berhasil diaktifkan kembali.";
        }

        AdminActivityLog::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'action' => $action,
            'description' => $desc,
        ]);

        return back()->with('success', $message);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Gunakan menu Profil Admin untuk mengganti password admin.');

        $validated = $request->validate([
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        AdminActivityLog::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'action' => 'reset_password',
            'description' => "Mereset password akun {$user->name} ({$user->email}).",
        ]);

        return back()->with('success', "Password untuk {$user->name} berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Tidak dapat menghapus akun administrator.');

        $name = $user->name;
        $email = $user->email;

        AdminActivityLog::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => null,
            'action' => 'delete_user',
            'description' => "Menghapus permanen akun {$name} ({$email}).",
        ]);

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$name} berhasil dihapus permanen.");
    }
}
