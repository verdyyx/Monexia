@extends('layouts.admin')

@section('page_title', 'Detail Pengguna')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <a href="{{ route('admin.users.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-xs text-ink-secondary hover:text-lavender">
            &larr; Kembali ke Kelola User
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Detail Akun Pengguna</h1>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="dp-btn-secondary py-2 text-xs">Edit Data</a>
        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="dp-btn-primary py-2 text-xs">
                {{ $user->status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
            </button>
        </form>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    {{-- Profil Akun --}}
    <div class="space-y-6 lg:col-span-5">
        <div class="dp-card p-6">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-lavender-soft text-lg font-bold text-lavender-light">
                    {{ $user->initials() }}
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-lg font-semibold text-ink">{{ $user->name }}</h2>
                    <p class="truncate text-xs text-ink-secondary">{{ $user->email }}</p>
                    <div class="mt-2">
                        <x-status-badge :status="$user->status" />
                    </div>
                </div>
            </div>

            <dl class="mt-6 space-y-3 border-t border-line pt-5 text-xs">
                <div class="flex justify-between gap-3">
                    <dt class="text-ink-muted">No. HP / WhatsApp</dt>
                    <dd class="font-medium text-ink">{{ $user->phone ?: '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-ink-muted">Tanggal Daftar</dt>
                    <dd class="font-medium text-ink">{{ format_tanggal_id($user->created_at, 'd M Y, H:i') }} WIB</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-ink-muted">Tanggal Disetujui</dt>
                    <dd class="font-medium text-ink">{{ $user->approved_at ? format_tanggal_id($user->approved_at, 'd M Y, H:i') . ' WIB' : '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-ink-muted">Disetujui Oleh</dt>
                    <dd class="font-medium text-ink">{{ $user->approver?->name ?? '-' }}</dd>
                </div>
                @if ($user->rejection_reason)
                    <div class="rounded-xl border border-expense/25 bg-expense-soft p-3">
                        <dt class="font-medium text-expense">Alasan Penolakan</dt>
                        <dd class="mt-1 text-expense/90">{{ $user->rejection_reason }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Reset Password User --}}
        <div class="dp-card p-6">
            <h3 class="text-base font-semibold text-ink">Reset Password Pengguna</h3>
            <p class="mt-1 text-xs text-ink-secondary">Tetapkan password baru untuk akun ini jika pengguna lupa akses masuk.</p>

            <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="mt-4 space-y-3.5">
                @csrf
                @method('PATCH')
                <div>
                    <label for="new_password" class="dp-label">Password Baru</label>
                    <input id="new_password" type="password" name="new_password" required minlength="8" placeholder="Minimal 8 karakter" class="dp-input">
                </div>
                <div>
                    <label for="new_password_confirmation" class="dp-label">Konfirmasi Password Baru</label>
                    <input id="new_password_confirmation" type="password" name="new_password_confirmation" required minlength="8" placeholder="Ulangi password baru" class="dp-input">
                </div>
                <button type="submit" class="dp-btn-secondary w-full py-2.5 text-xs">Simpan Password Baru</button>
            </form>
        </div>

        {{-- Zona Berbahaya --}}
        <div class="dp-card border-expense/30 p-6">
            <h3 class="text-sm font-semibold text-expense">Hapus Permanen</h3>
            <p class="mt-1 text-xs text-ink-secondary">Menghapus akun akan menghapus seluruh data terkait akun ini dari sistem secara permanen.</p>
            <button type="button" data-modal-open="delete-detail-modal" class="mt-4 inline-flex items-center rounded-full border border-expense/40 bg-expense-soft px-4 py-2 text-xs font-medium text-expense transition hover:bg-expense hover:text-white">
                Hapus Akun Ini
            </button>

            <div id="delete-detail-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                <div class="dp-card w-full max-w-md p-6">
                    <h3 class="text-base font-semibold text-ink">Konfirmasi Hapus Akun</h3>
                    <p class="mt-2 text-xs text-ink-secondary">Yakin hapus permanen akun <span class="font-semibold text-ink">{{ $user->name }}</span>?</p>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center rounded-full bg-expense px-5 py-2 text-xs font-semibold text-white hover:opacity-90">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Catatan Privasi + Log Akun --}}
    <div class="space-y-6 lg:col-span-7">
        <div class="dp-card flex items-start gap-3.5 border-lavender/25 p-5">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-lavender-soft text-lavender">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-ink">Data Keuangan Dilindungi Privasi</h3>
                <p class="mt-1 text-xs leading-relaxed text-ink-secondary">
                    Sesuai kebijakan keamanan Monexia, administrator tidak dapat melihat saldo, dompet, transaksi, tabungan, hutang/piutang, anggaran, ataupun laporan keuangan milik pengguna ini.
                </p>
            </div>
        </div>

        <div class="dp-card p-6">
            <h3 class="text-base font-semibold text-ink">Riwayat Aksi Admin pada Akun Ini</h3>
            <p class="mt-0.5 text-xs text-ink-muted">Mencatat aktivitas persetujuan, perubahan profil, status, dan reset password.</p>

            @if ($logs->isEmpty())
                <p class="py-10 text-center text-xs text-ink-muted">Belum ada catatan aktivitas admin untuk akun ini.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($logs as $log)
                        <div class="dp-tile p-3.5">
                            <p class="text-xs text-ink">{{ $log->description }}</p>
                            <p class="mt-1 text-[11px] text-ink-muted">
                                Oleh {{ $log->admin?->name ?? 'Sistem' }} &middot; {{ format_tanggal_id($log->created_at, 'd M Y, H:i') }} WIB
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
