@extends('layouts.admin')

@section('page_title', 'Kelola Pengguna')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Kelola Pengguna</h1>
        <p class="mt-1 text-sm text-ink-secondary">Cari, lihat profil, ubah data, nonaktifkan, reset password, atau hapus akun pengguna.</p>
    </div>
</div>

{{-- Filter Status & Pencarian --}}
<div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex flex-wrap gap-1.5">
        @php
            $filters = [
                'all' => 'Semua',
                'active' => 'Aktif',
                'pending' => 'Menunggu',
                'inactive' => 'Nonaktif',
                'rejected' => 'Ditolak',
            ];
        @endphp
        @foreach ($filters as $key => $label)
            <a
                href="{{ route('admin.users.index', ['status' => $key, 'q' => $search]) }}"
                class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $status === $key ? 'border-lavender bg-lavender text-canvas' : 'border-line bg-card text-ink-secondary hover:border-lavender/40 hover:text-ink' }}"
            >
                {{ $label }}
                <span class="text-[10px] {{ $status === $key ? 'text-canvas/80' : 'text-ink-muted' }}">{{ $counts[$key] }}</span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, HP..." class="dp-input w-full sm:w-64">
        <button type="submit" class="dp-btn-secondary shrink-0 px-4 py-2 text-xs">Cari</button>
        @if ($search !== '')
            <a href="{{ route('admin.users.index', ['status' => $status]) }}" class="dp-btn-ghost shrink-0 px-3 py-2 text-xs">Reset</a>
        @endif
    </form>
</div>

<div class="dp-card p-5 sm:p-6">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-xs">
            <thead>
                <tr class="border-b border-line text-ink-muted">
                    <th class="pb-3 font-medium">Pengguna</th>
                    <th class="pb-3 font-medium">No. HP</th>
                    <th class="pb-3 font-medium">Status</th>
                    <th class="pb-3 font-medium">Terdaftar</th>
                    <th class="pb-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($users as $u)
                    <tr class="transition hover:bg-tile/40">
                        <td class="py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-lavender-soft text-[11px] font-semibold text-lavender-light">
                                    {{ $u->initials() }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.users.show', $u) }}" class="block truncate font-medium text-ink hover:text-lavender">{{ $u->name }}</a>
                                    <span class="block truncate text-[11px] text-ink-muted">{{ $u->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 text-ink-secondary">{{ $u->phone ?: '-' }}</td>
                        <td class="py-3.5"><x-status-badge :status="$u->status" /></td>
                        <td class="py-3.5 text-ink-secondary">{{ format_tanggal_id($u->created_at) }}</td>
                        <td class="py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.users.show', $u) }}" class="rounded-lg border border-line bg-tile px-2.5 py-1.5 text-[11px] font-medium text-ink-secondary transition hover:border-lavender/50 hover:text-ink">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.users.edit', $u) }}" class="rounded-lg border border-line bg-tile px-2.5 py-1.5 text-[11px] font-medium text-lavender-light transition hover:border-lavender/50">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="rounded-lg border px-2.5 py-1.5 text-[11px] font-medium transition {{ $u->status === 'active' ? 'border-warning/30 bg-warning-soft text-warning hover:bg-warning hover:text-canvas' : 'border-income/30 bg-income-soft text-income hover:bg-income hover:text-canvas' }}"
                                    >
                                        {{ $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <button
                                    type="button"
                                    data-modal-open="delete-user-modal-{{ $u->id }}"
                                    class="rounded-lg border border-expense/30 bg-expense-soft px-2.5 py-1.5 text-[11px] font-medium text-expense transition hover:bg-expense hover:text-white"
                                >
                                    Hapus
                                </button>
                            </div>

                            {{-- Modal Konfirmasi Hapus --}}
                            <div id="delete-user-modal-{{ $u->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                                <div class="dp-card w-full max-w-md p-6 text-left">
                                    <h3 class="text-base font-semibold text-ink">Hapus Akun Pengguna</h3>
                                    <p class="mt-2 text-xs leading-relaxed text-ink-secondary">
                                        Apakah Anda yakin ingin menghapus permanen akun <span class="font-semibold text-ink">{{ $u->name }}</span> ({{ $u->email }})? Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                    <div class="mt-5 flex justify-end gap-2">
                                        <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-expense px-5 py-2 text-xs font-semibold text-white transition hover:opacity-90">
                                                Ya, Hapus Permanen
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <p class="text-sm font-medium text-ink">Tidak ada pengguna ditemukan</p>
                            <p class="mt-1 text-xs text-ink-muted">Coba ubah filter status atau kata kunci pencarian.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links('components.pagination') }}
    </div>
</div>
@endsection
