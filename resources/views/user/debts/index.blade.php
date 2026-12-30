@extends('layouts.user')

@section('page_title', 'Hutang & Piutang')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Hutang &amp; Piutang</h1>
        <p class="mt-1 text-sm text-ink-secondary">Catat jatuh tempo, riwayat cicilan, dan pantau status pelunasan otomatis.</p>
    </div>
    <button type="button" data-modal-open="add-debt-modal" class="dp-btn-primary py-2 text-xs">+ Catat Baru</button>
</div>

{{-- Ringkasan KPI --}}
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Sisa Hutang Saya</p>
        <p class="mt-1.5 text-2xl font-bold text-expense" data-balance-value data-balance-real="{{ rupiah($totalPayableRemaining) }}" data-balance-mask="Rp ••••••">{{ rupiah($totalPayableRemaining) }}</p>
        <p class="mt-1 text-[11px] text-ink-muted">Kewajiban belum lunas</p>
    </div>
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Sisa Piutang</p>
        <p class="mt-1.5 text-2xl font-bold text-income" data-balance-value data-balance-real="{{ rupiah($totalReceivableRemaining) }}" data-balance-mask="Rp ••••••">{{ rupiah($totalReceivableRemaining) }}</p>
        <p class="mt-1 text-[11px] text-ink-muted">Dana yang dipinjam orang lain</p>
    </div>
    <div class="dp-card {{ $overdueCount > 0 ? 'border-expense/40' : '' }} p-5">
        <p class="text-xs text-ink-muted">Lewat Jatuh Tempo</p>
        <p class="mt-1.5 text-2xl font-bold {{ $overdueCount > 0 ? 'text-expense' : 'text-ink' }}">{{ $overdueCount }} <span class="text-sm font-normal text-ink-muted">catatan</span></p>
        <p class="mt-1 text-[11px] text-ink-muted">{{ $overdueCount > 0 ? 'Segera tindak lanjuti pembayaran' : 'Semua masih tepat waktu' }}</p>
    </div>
</div>

{{-- Filter Tab Jenis & Status --}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="inline-flex rounded-full border border-line bg-card p-1 text-xs font-medium">
        <a href="{{ route('debts.index', ['type' => 'all', 'status' => $status]) }}" class="rounded-full px-4 py-1.5 transition {{ $type === 'all' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">Semua</a>
        <a href="{{ route('debts.index', ['type' => 'payable', 'status' => $status]) }}" class="rounded-full px-4 py-1.5 transition {{ $type === 'payable' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">Hutang Saya</a>
        <a href="{{ route('debts.index', ['type' => 'receivable', 'status' => $status]) }}" class="rounded-full px-4 py-1.5 transition {{ $type === 'receivable' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">Piutang</a>
    </div>

    <div class="flex flex-wrap gap-1.5 text-[11px] font-medium">
        @foreach (['all' => 'Semua Status', 'unpaid' => 'Belum Lunas', 'partial' => 'Dicicil', 'paid' => 'Lunas'] as $k => $lbl)
            <a href="{{ route('debts.index', ['type' => $type, 'status' => $k]) }}" class="rounded-full border px-3 py-1.5 transition {{ $status === $k ? 'border-lavender bg-lavender-soft text-lavender-light' : 'border-line bg-card text-ink-secondary hover:text-ink' }}">{{ $lbl }}</a>
        @endforeach
    </div>
</div>

{{-- Daftar Hutang / Piutang --}}
<div class="dp-card p-5 sm:p-6">
    @if ($debts->isEmpty())
        <div class="py-12 text-center">
            <p class="text-sm font-medium text-ink">Belum ada catatan hutang atau piutang</p>
            <button type="button" data-modal-open="add-debt-modal" class="dp-btn-primary mt-4 py-2 text-xs">+ Tambah Catatan</button>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($debts as $debt)
                @php
                    $remaining = $debt->remainingAmount();
                    $pct = $debt->progressPercent();
                    $isOverdue = $debt->status !== 'paid' && $debt->due_date && $debt->due_date->isPast() && ! $debt->due_date->isToday();
                    $isSoon = $debt->status !== 'paid' && $debt->due_date && ! $isOverdue && now()->diffInDays($debt->due_date, false) <= 7;
                    $statusClass = match ($debt->status) {
                        'paid' => 'bg-income-soft text-income border-income/25',
                        'partial' => 'bg-warning-soft text-warning border-warning/25',
                        default => 'bg-expense-soft text-expense border-expense/25',
                    };
                @endphp
                <div class="dp-tile flex flex-col justify-between gap-4 p-4 lg:flex-row lg:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="dp-badge border text-[10px] {{ $debt->type === 'payable' ? 'border-expense/25 bg-expense-soft text-expense' : 'border-income/25 bg-income-soft text-income' }}">
                                {{ $debt->type === 'payable' ? 'Hutang' : 'Piutang' }}
                            </span>
                            <a href="{{ route('debts.show', $debt) }}" class="text-sm font-semibold text-ink hover:text-lavender">{{ $debt->title }}</a>
                            <span class="dp-badge border text-[10px] {{ $statusClass }}">{{ $debt->statusLabel() }}</span>
                            @if ($isOverdue)
                                <span class="dp-badge border border-expense/40 bg-expense-soft text-[10px] text-expense">Terlambat</span>
                            @elseif ($isSoon)
                                <span class="dp-badge border border-warning/40 bg-warning-soft text-[10px] text-warning">Segera Jatuh Tempo</span>
                            @endif
                        </div>

                        <p class="mt-1 text-xs text-ink-secondary">
                            Pihak: <span class="font-medium text-ink">{{ $debt->counterparty_name }}</span>
                            @if ($debt->due_date)
                                &middot; Jatuh tempo: {{ format_tanggal_id($debt->due_date) }}
                            @endif
                            &middot; {{ $debt->payments_count }} cicilan
                        </p>

                        <div class="mt-2.5 flex max-w-md items-center gap-3">
                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-card">
                                <div class="h-full rounded-full {{ $debt->status === 'paid' ? 'bg-income' : 'bg-lavender' }}" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="text-[11px] font-medium text-ink-muted">{{ $pct }}%</span>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center justify-between gap-4 lg:flex-col lg:items-end lg:gap-1.5">
                        <div class="text-left lg:text-right">
                            <p class="text-xs text-ink-muted">Sisa: <span class="font-bold text-ink" data-balance-value data-balance-real="{{ rupiah($remaining) }}" data-balance-mask="Rp •••••">{{ rupiah($remaining) }}</span></p>
                            <p class="text-[10px] text-ink-muted">Total {{ rupiah($debt->total_amount) }}</p>
                        </div>
                        <a href="{{ route('debts.show', $debt) }}" class="rounded-full border border-line bg-card px-4 py-1.5 text-[11px] font-medium text-lavender-light transition hover:border-lavender/50">
                            {{ $debt->status === 'paid' ? 'Lihat Riwayat' : 'Catat Cicilan' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $debts->links('components.pagination') }}</div>
    @endif
</div>

{{-- Modal Tambah Hutang/Piutang --}}
<div id="add-debt-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
    <div class="dp-card w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-ink">Catat Hutang / Piutang Baru</h3>
        <form method="POST" action="{{ route('debts.store') }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="dp-label">Jenis Catatan</label>
                <select name="type" required class="dp-input">
                    <option value="payable">Hutang Saya (Saya meminjam)</option>
                    <option value="receivable">Piutang (Orang meminjam ke saya)</option>
                </select>
            </div>
            <div>
                <label class="dp-label">Judul</label>
                <input type="text" name="title" required maxlength="150" placeholder="Contoh: Cicilan Laptop / Pinjaman Budi" class="dp-input">
            </div>
            <div>
                <label class="dp-label">Nama Pihak Terkait</label>
                <input type="text" name="counterparty_name" required maxlength="120" placeholder="Nama orang / bank / lembaga" class="dp-input">
            </div>
            <div>
                <label class="dp-label">Total Nominal (Rp)</label>
                <input type="number" name="total_amount" min="1" step="1" required placeholder="1500000" class="dp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Jatuh Tempo</label>
                    <input type="date" name="due_date" class="dp-input">
                </div>
            </div>
            <div>
                <label class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                <textarea name="notes" rows="2" maxlength="500" class="dp-input"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan Catatan</button>
            </div>
        </form>
    </div>
</div>
@endsection
