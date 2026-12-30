@extends('layouts.admin')

@section('page_title', 'Dashboard Admin')

@section('content')
<div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-ink-secondary">Kelola persetujuan pendaftaran dan akun pengguna Monexia.</p>
    </div>
    <div class="flex flex-wrap gap-2.5">
        <a href="{{ route('admin.registrations.index') }}" class="dp-btn-secondary">
            Antrean Pendaftar
            @if ($stats['pending'] > 0)
                <span class="rounded-full bg-warning px-2 py-0.5 text-[11px] font-bold text-canvas">{{ $stats['pending'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.users.index') }}" class="dp-btn-primary">Kelola Pengguna</a>
    </div>
</div>

{{-- Peringatan Privasi --}}
<div class="mb-6 flex items-center gap-3 rounded-2xl border border-lavender/25 bg-lavender-soft/60 px-4 py-3 text-xs text-lavender-light">
    <svg class="h-4 w-4 shrink-0 text-lavender" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
    </svg>
    <span>Mode Privasi Aktif: Administrator hanya mengakses data akun &amp; status pengguna, tanpa akses ke data keuangan pribadi pengguna.</span>
</div>

{{-- Kartu Statistik Akun --}}
<div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="dp-card p-5">
        <p class="text-xs font-medium text-ink-secondary">Total Pengguna</p>
        <p class="mt-2 text-3xl font-bold text-ink">{{ $stats['total'] }}</p>
        <p class="mt-1 text-[11px] text-ink-muted">Seluruh akun non-admin</p>
    </div>
    <div class="dp-card border-warning/30 p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-medium text-ink-secondary">Menunggu Persetujuan</p>
            <span class="h-2 w-2 rounded-full bg-warning"></span>
        </div>
        <p class="mt-2 text-3xl font-bold text-warning">{{ $stats['pending'] }}</p>
        <a href="{{ route('admin.registrations.index') }}" class="mt-1 inline-block text-[11px] text-lavender hover:underline">Tinjau pendaftar &rarr;</a>
    </div>
    <div class="dp-card p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-medium text-ink-secondary">Pengguna Aktif</p>
            <span class="h-2 w-2 rounded-full bg-income"></span>
        </div>
        <p class="mt-2 text-3xl font-bold text-income">{{ $stats['active'] }}</p>
        <p class="mt-1 text-[11px] text-ink-muted">Dapat masuk ke dashboard</p>
    </div>
    <div class="dp-card p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-medium text-ink-secondary">Nonaktif / Ditolak</p>
            <span class="h-2 w-2 rounded-full bg-expense"></span>
        </div>
        <p class="mt-2 text-3xl font-bold text-ink">{{ $stats['inactive'] + $stats['rejected'] }}</p>
        <p class="mt-1 text-[11px] text-ink-muted">{{ $stats['inactive'] }} nonaktif &middot; {{ $stats['rejected'] }} ditolak</p>
    </div>
</div>

{{-- Grid Utama --}}
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Antrean Pendaftar Terbaru --}}
    <div class="dp-card p-5 lg:col-span-7 sm:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-ink">Pendaftar Menunggu Persetujuan</h2>
                <p class="text-xs text-ink-muted">Setujui atau tolak akun baru agar dapat menggunakan Monexia.</p>
            </div>
            <a href="{{ route('admin.registrations.index') }}" class="text-xs font-medium text-lavender hover:underline">Lihat semua</a>
        </div>

        @if ($pendingUsers->isEmpty())
            <div class="dp-tile flex flex-col items-center justify-center py-10 text-center">
                <span class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-income-soft text-income">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <p class="text-sm font-medium text-ink">Tidak ada pendaftar menunggu</p>
                <p class="mt-1 text-xs text-ink-muted">Semua pendaftaran baru sudah diproses.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($pendingUsers as $pending)
                    <div class="dp-tile flex flex-col justify-between gap-3 p-4 sm:flex-row sm:items-center">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-lavender-soft text-xs font-semibold text-lavender-light">
                                {{ $pending->initials() }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-ink">{{ $pending->name }}</p>
                                <p class="truncate text-xs text-ink-secondary">{{ $pending->email }}</p>
                                <p class="text-[11px] text-ink-muted">Daftar {{ $pending->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <form method="POST" action="{{ route('admin.registrations.approve', $pending) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-income px-3.5 py-1.5 text-xs font-semibold text-canvas transition hover:opacity-90">
                                    Setujui
                                </button>
                            </form>
                            <button
                                type="button"
                                data-modal-open="reject-modal-dash-{{ $pending->id }}"
                                class="inline-flex items-center gap-1.5 rounded-full border border-expense/40 bg-expense-soft px-3.5 py-1.5 text-xs font-medium text-expense transition hover:bg-expense hover:text-white"
                            >
                                Tolak
                            </button>
                        </div>
                    </div>

                    {{-- Modal Tolak --}}
                    <div id="reject-modal-dash-{{ $pending->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                        <div class="dp-card w-full max-w-md p-6">
                            <h3 class="text-base font-semibold text-ink">Tolak Pendaftaran</h3>
                            <p class="mt-1 text-xs text-ink-secondary">Tolak akun <span class="font-medium text-ink">{{ $pending->name }}</span> ({{ $pending->email }})?</p>
                            <form method="POST" action="{{ route('admin.registrations.reject', $pending) }}" class="mt-4 space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="dp-label">Alasan Penolakan <span class="text-ink-muted">(opsional)</span></label>
                                    <textarea name="rejection_reason" rows="3" maxlength="255" placeholder="Contoh: Email tidak valid atau data belum lengkap." class="dp-input"></textarea>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-expense px-5 py-2 text-xs font-semibold text-white transition hover:opacity-90">Konfirmasi Tolak</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Log Aktivitas Admin Terbaru --}}
    <div class="dp-card p-5 lg:col-span-5 sm:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-ink">Aktivitas Admin Terbaru</h2>
                <p class="text-xs text-ink-muted">Riwayat pengelolaan akun pengguna.</p>
            </div>
            <a href="{{ route('admin.logs.index') }}" class="text-xs font-medium text-lavender hover:underline">Semua log</a>
        </div>

        @if ($recentLogs->isEmpty())
            <p class="py-8 text-center text-xs text-ink-muted">Belum ada catatan aktivitas.</p>
        @else
            <div class="space-y-3">
                @foreach ($recentLogs as $log)
                    <div class="flex items-start gap-3 border-b border-line pb-3 last:border-b-0 last:pb-0">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ in_array($log->action, ['approve', 'activate']) ? 'bg-income' : (in_array($log->action, ['reject', 'delete_user', 'deactivate']) ? 'bg-expense' : 'bg-lavender') }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs leading-relaxed text-ink">{{ $log->description }}</p>
                            <p class="mt-0.5 text-[11px] text-ink-muted">
                                {{ $log->admin?->name ?? 'Sistem' }} &middot; {{ $log->created_at->locale('id')->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Pengguna Terbaru --}}
<div class="dp-card mt-6 p-5 sm:p-6">
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-base font-semibold text-ink">Pengguna Terdaftar Terbaru</h2>
            <p class="text-xs text-ink-muted">Ringkasan akun yang baru bergabung.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-lavender hover:underline">Kelola semua</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[540px] text-left text-xs">
            <thead>
                <tr class="border-b border-line text-ink-muted">
                    <th class="pb-3 font-medium">Pengguna</th>
                    <th class="pb-3 font-medium">Status</th>
                    <th class="pb-3 font-medium">Terdaftar</th>
                    <th class="pb-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($latestUsers as $u)
                    <tr class="transition hover:bg-tile/50">
                        <td class="py-3">
                            <p class="font-medium text-ink">{{ $u->name }}</p>
                            <p class="text-[11px] text-ink-muted">{{ $u->email }}</p>
                        </td>
                        <td class="py-3"><x-status-badge :status="$u->status" /></td>
                        <td class="py-3 text-ink-secondary">{{ format_tanggal_id($u->created_at) }}</td>
                        <td class="py-3 text-right">
                            <a href="{{ route('admin.users.show', $u) }}" class="text-xs font-medium text-lavender hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-ink-muted">Belum ada pengguna terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
