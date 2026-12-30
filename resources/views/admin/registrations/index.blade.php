@extends('layouts.admin')

@section('page_title', 'Pendaftar Baru')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Antrean Pendaftar</h1>
        <p class="mt-1 text-sm text-ink-secondary">Tinjau dan setujui atau tolak pendaftaran akun baru.</p>
    </div>
</div>

{{-- Tab & Search --}}
<div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
    <div class="inline-flex rounded-full border border-line bg-card p-1">
        <a
            href="{{ route('admin.registrations.index', ['tab' => 'pending', 'q' => $search]) }}"
            class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-medium transition {{ $tab === 'pending' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}"
        >
            Menunggu
            <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $tab === 'pending' ? 'bg-canvas/20 text-canvas' : 'bg-warning-soft text-warning' }}">{{ $pendingCount }}</span>
        </a>
        <a
            href="{{ route('admin.registrations.index', ['tab' => 'rejected', 'q' => $search]) }}"
            class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-medium transition {{ $tab === 'rejected' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}"
        >
            Ditolak
            <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $tab === 'rejected' ? 'bg-canvas/20 text-canvas' : 'bg-expense-soft text-expense' }}">{{ $rejectedCount }}</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.registrations.index') }}" class="flex gap-2">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama / email / HP..." class="dp-input w-full sm:w-64">
        <button type="submit" class="dp-btn-secondary shrink-0 px-4 py-2 text-xs">Cari</button>
    </form>
</div>

<div class="dp-card p-5 sm:p-6">
    @if ($registrations->isEmpty())
        <div class="py-12 text-center">
            <p class="text-sm font-medium text-ink">Tidak ada data pendaftar {{ $tab === 'pending' ? 'menunggu' : 'ditolak' }}</p>
            <p class="mt-1 text-xs text-ink-muted">Coba ubah kata kunci pencarian atau periksa tab lain.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($registrations as $reg)
                <div class="dp-tile flex flex-col justify-between gap-4 p-4 md:flex-row md:items-center">
                    <div class="flex min-w-0 items-start gap-3.5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-lavender-soft text-xs font-semibold text-lavender-light">
                            {{ $reg->initials() }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-ink">{{ $reg->name }}</p>
                                <x-status-badge :status="$reg->status" />
                            </div>
                            <p class="mt-0.5 text-xs text-ink-secondary">{{ $reg->email }} @if($reg->phone) &middot; {{ $reg->phone }} @endif</p>
                            <p class="mt-0.5 text-[11px] text-ink-muted">Mendaftar pada {{ format_tanggal_id($reg->created_at, 'd M Y, H:i') }} WIB</p>
                            @if ($reg->rejection_reason)
                                <p class="mt-1.5 rounded-lg border border-expense/25 bg-expense-soft px-2.5 py-1 text-[11px] text-expense">
                                    Alasan ditolak: {{ $reg->rejection_reason }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <a href="{{ route('admin.users.show', $reg) }}" class="dp-btn-secondary px-3.5 py-1.5 text-xs">Detail</a>
                        <form method="POST" action="{{ route('admin.registrations.approve', $reg) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center rounded-full bg-income px-4 py-1.5 text-xs font-semibold text-canvas transition hover:opacity-90">
                                Setujui
                            </button>
                        </form>
                        @if ($tab === 'pending')
                            <button
                                type="button"
                                data-modal-open="reject-modal-{{ $reg->id }}"
                                class="inline-flex items-center rounded-full border border-expense/40 bg-expense-soft px-4 py-1.5 text-xs font-medium text-expense transition hover:bg-expense hover:text-white"
                            >
                                Tolak
                            </button>
                        @endif
                    </div>
                </div>

                @if ($tab === 'pending')
                    <div id="reject-modal-{{ $reg->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                        <div class="dp-card w-full max-w-md p-6">
                            <h3 class="text-base font-semibold text-ink">Tolak Pendaftaran</h3>
                            <p class="mt-1 text-xs text-ink-secondary">Anda akan menolak pendaftaran <span class="font-medium text-ink">{{ $reg->name }}</span>.</p>
                            <form method="POST" action="{{ route('admin.registrations.reject', $reg) }}" class="mt-4 space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="dp-label">Alasan Penolakan <span class="text-ink-muted">(opsional)</span></label>
                                    <textarea name="rejection_reason" rows="3" maxlength="255" placeholder="Jelaskan singkat alasan penolakan..." class="dp-input"></textarea>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-expense px-5 py-2 text-xs font-semibold text-white transition hover:opacity-90">Konfirmasi Tolak</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="mt-4">
            {{ $registrations->links('components.pagination') }}
        </div>
    @endif
</div>
@endsection
