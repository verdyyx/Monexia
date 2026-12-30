@extends('layouts.admin')

@section('page_title', 'Log Aktivitas Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-ink">Log Aktivitas Admin</h1>
    <p class="mt-1 text-sm text-ink-secondary">Catatan seluruh aksi administratif akun. Tidak memuat data keuangan pribadi pengguna.</p>
</div>

<div class="mb-5 flex flex-wrap gap-1.5">
    @php
        $actions = [
            'all' => 'Semua',
            'approve' => 'Setujui',
            'reject' => 'Tolak',
            'edit_user' => 'Edit Profil',
            'activate' => 'Aktifkan',
            'deactivate' => 'Nonaktifkan',
            'reset_password' => 'Reset Password',
            'delete_user' => 'Hapus User',
        ];
    @endphp
    @foreach ($actions as $key => $label)
        <a
            href="{{ route('admin.logs.index', ['action' => $key]) }}"
            class="rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $action === $key ? 'border-lavender bg-lavender text-canvas' : 'border-line bg-card text-ink-secondary hover:border-lavender/40 hover:text-ink' }}"
        >
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="dp-card p-5 sm:p-6">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-xs">
            <thead>
                <tr class="border-b border-line text-ink-muted">
                    <th class="pb-3 font-medium">Waktu</th>
                    <th class="pb-3 font-medium">Aksi</th>
                    <th class="pb-3 font-medium">Deskripsi</th>
                    <th class="pb-3 font-medium">Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($logs as $log)
                    @php
                        $badgeColor = match ($log->action) {
                            'approve', 'activate' => 'bg-income-soft text-income border-income/25',
                            'reject', 'deactivate', 'delete_user' => 'bg-expense-soft text-expense border-expense/25',
                            default => 'bg-lavender-soft text-lavender-light border-lavender/25',
                        };
                    @endphp
                    <tr class="transition hover:bg-tile/40">
                        <td class="whitespace-nowrap py-3.5 text-ink-secondary">{{ format_tanggal_id($log->created_at, 'd M Y, H:i') }}</td>
                        <td class="whitespace-nowrap py-3.5">
                            <span class="dp-badge border {{ $badgeColor }}">{{ $actions[$log->action] ?? $log->action }}</span>
                        </td>
                        <td class="py-3.5 text-ink">{{ $log->description }}</td>
                        <td class="whitespace-nowrap py-3.5 text-ink-secondary">{{ $log->admin?->name ?? 'Sistem' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-ink-muted">Belum ada catatan log aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links('components.pagination') }}
    </div>
</div>
@endsection
