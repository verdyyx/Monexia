@extends('layouts.user')

@section('page_title', $debt->title)

@section('content')
@php
    $remaining = $debt->remainingAmount();
    $pct = $debt->progressPercent();
@endphp

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <a href="{{ route('debts.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-xs text-ink-secondary hover:text-lavender">&larr; Kembali ke Hutang &amp; Piutang</a>
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $debt->title }}</h1>
            <span class="dp-badge border {{ $debt->status === 'paid' ? 'border-income/30 bg-income-soft text-income' : ($debt->status === 'partial' ? 'border-warning/30 bg-warning-soft text-warning' : 'border-expense/30 bg-expense-soft text-expense') }}">
                {{ $debt->statusLabel() }}
            </span>
        </div>
        <p class="mt-1 text-xs text-ink-secondary">
            {{ $debt->type === 'payable' ? 'Hutang kepada' : 'Piutang dari' }} <span class="font-semibold text-ink">{{ $debt->counterparty_name }}</span>
            @if ($debt->due_date) &middot; Jatuh tempo {{ format_tanggal_id($debt->due_date) }} @endif
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button type="button" data-modal-open="edit-debt-modal" class="dp-btn-secondary py-2 text-xs">Edit</button>
        <form method="POST" action="{{ route('debts.destroy', $debt) }}" onsubmit="return confirm('Hapus catatan {{ $debt->title }} beserta riwayat cicilannya?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-expense/30 bg-expense-soft px-4 py-2 text-xs font-medium text-expense hover:bg-expense hover:text-white">Hapus</button>
        </form>
    </div>
</div>

<div class="dp-card mb-6 p-6">
    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <p class="text-xs text-ink-muted">Total Nominal</p>
            <p class="mt-1 text-xl font-bold text-ink">{{ rupiah($debt->total_amount) }}</p>
        </div>
        <div>
            <p class="text-xs text-ink-muted">Sudah Terbayar</p>
            <p class="mt-1 text-xl font-bold text-income">{{ rupiah($debt->paid_amount) }}</p>
        </div>
        <div>
            <p class="text-xs text-ink-muted">Sisa</p>
            <p class="mt-1 text-xl font-bold {{ $remaining > 0 ? 'text-warning' : 'text-income' }}">{{ rupiah($remaining) }}</p>
        </div>
    </div>
    <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-tile">
        <div class="h-full rounded-full transition-all duration-300 {{ $debt->status === 'paid' ? 'bg-income' : 'bg-lavender' }}" style="width: {{ $pct }}%"></div>
    </div>
    @if ($debt->notes)
        <p class="mt-4 rounded-xl bg-tile px-4 py-3 text-xs text-ink-secondary">{{ $debt->notes }}</p>
    @endif
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <div class="dp-card p-6 lg:col-span-4">
        <h2 class="text-base font-semibold text-ink">Catat Cicilan</h2>
        @if ($remaining <= 0)
            <div class="mt-4 rounded-xl border border-income/30 bg-income-soft p-4 text-xs text-income">
                Catatan ini sudah <strong>Lunas</strong> sepenuhnya.
            </div>
        @else
            <form method="POST" action="{{ route('debts.payments.store', $debt) }}" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="dp-label">Nominal Cicilan (Rp)</label>
                    <input type="number" name="amount" min="1" max="{{ (int) $remaining }}" step="1" value="{{ (int) $remaining }}" required class="dp-input">
                    <p class="mt-1 text-[10px] text-ink-muted">Maksimal sisa: {{ rupiah($remaining) }}</p>
                </div>
                <div>
                    <label class="dp-label">{{ $debt->type === 'payable' ? 'Bayar dari Dompet' : 'Terima ke Dompet' }} <span class="text-ink-muted">(opsional)</span></label>
                    <select name="wallet_id" class="dp-input">
                        <option value="">Catat manual (tanpa ubah dompet)</option>
                        @foreach ($wallets as $w)
                            <option value="{{ $w->id }}">{{ $w->name }} ({{ rupiah($w->current_balance) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="dp-label">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                    <input type="text" name="notes" maxlength="255" placeholder="Cicilan ke-..." class="dp-input">
                </div>
                <button type="submit" class="dp-btn-primary w-full py-2.5 text-xs">Simpan Cicilan</button>
            </form>
        @endif
    </div>

    <div class="dp-card p-6 lg:col-span-8">
        <h2 class="text-base font-semibold text-ink">Riwayat Cicilan</h2>
        @if ($payments->isEmpty())
            <p class="py-12 text-center text-xs text-ink-muted">Belum ada cicilan tercatat.</p>
        @else
            <div class="mt-4 space-y-2.5">
                @foreach ($payments as $pay)
                    <div class="dp-tile flex flex-col justify-between gap-3 p-3.5 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-semibold text-ink">
                                Pembayaran Cicilan
                                @if ($pay->wallet) <span class="font-normal text-ink-muted">&middot; {{ $pay->wallet->name }}</span> @endif
                            </p>
                            <p class="mt-0.5 text-[11px] text-ink-muted">
                                {{ format_tanggal_id($pay->payment_date) }}
                                @if ($pay->notes) &middot; {{ $pay->notes }} @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="text-xs font-bold text-income">{{ rupiah($pay->amount) }}</span>
                            <form method="POST" action="{{ route('debts.payments.destroy', [$debt, $pay]) }}" onsubmit="return confirm('Batalkan cicilan ini? Status dan saldo dompet akan disesuaikan kembali.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-expense/30 bg-expense-soft px-2.5 py-1 text-[10px] font-medium text-expense hover:bg-expense hover:text-white">Batalkan</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $payments->links('components.pagination') }}</div>
        @endif
    </div>
</div>

{{-- Modal Edit Hutang/Piutang --}}
<div id="edit-debt-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
    <div class="dp-card w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-ink">Edit Catatan</h3>
        <form method="POST" action="{{ route('debts.update', $debt) }}" class="mt-4 space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label class="dp-label">Judul</label>
                <input type="text" name="title" value="{{ $debt->title }}" required class="dp-input">
            </div>
            <div>
                <label class="dp-label">Pihak Terkait</label>
                <input type="text" name="counterparty_name" value="{{ $debt->counterparty_name }}" required class="dp-input">
            </div>
            <div>
                <label class="dp-label">Total Nominal (Rp)</label>
                <input type="number" name="total_amount" value="{{ (float) $debt->total_amount }}" min="{{ max(1, (int) $debt->paid_amount) }}" step="1" required class="dp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $debt->start_date->toDateString() }}" required class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ $debt->due_date?->toDateString() }}" class="dp-input">
                </div>
            </div>
            <div>
                <label class="dp-label">Catatan</label>
                <textarea name="notes" rows="2" class="dp-input">{{ $debt->notes }}</textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
