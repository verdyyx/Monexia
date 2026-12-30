@extends('layouts.user')

@section('page_title', $savingGoal->name)

@section('content')
@php
    $pct = $savingGoal->progressPercent();
    $remaining = max(0, (float) $savingGoal->target_amount - (float) $savingGoal->current_amount);
@endphp

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <a href="{{ route('savings.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-xs text-ink-secondary hover:text-lavender">&larr; Kembali ke Target Tabungan</a>
        <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $savingGoal->name }}</h1>
        <p class="mt-0.5 text-xs text-ink-secondary">
            @if ($savingGoal->deadline)
                Tenggat: {{ format_tanggal_id($savingGoal->deadline) }}
                @if ($savingGoal->status !== 'completed')
                    ({{ $savingGoal->deadline->isPast() ? 'Lewat tenggat' : $savingGoal->deadline->diffForHumans() }})
                @endif
            @else
                Tanpa batas tenggat waktu
            @endif
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button type="button" data-modal-open="edit-goal-modal" class="dp-btn-secondary py-2 text-xs">Edit Target</button>
        <form method="POST" action="{{ route('savings.destroy', $savingGoal) }}" onsubmit="return confirm('Hapus target tabungan {{ $savingGoal->name }} beserta seluruh riwayatnya?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-expense/30 bg-expense-soft px-4 py-2 text-xs font-medium text-expense hover:bg-expense hover:text-white">Hapus</button>
        </form>
    </div>
</div>

{{-- Card Progress Utama --}}
<div class="dp-card mb-6 p-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs text-ink-muted">Dana Terkumpul</p>
            <p class="mt-1 text-3xl font-bold text-ink" data-balance-value data-balance-real="{{ rupiah($savingGoal->current_amount) }}" data-balance-mask="Rp ••••••">{{ rupiah($savingGoal->current_amount) }}</p>
            <p class="mt-1 text-xs text-ink-secondary">dari target <span class="font-semibold text-ink">{{ rupiah($savingGoal->target_amount) }}</span> ({{ $remaining > 0 ? 'kurang ' . rupiah($remaining) : 'Target Tercapai!' }})</p>
        </div>
        <span class="text-3xl font-bold text-lavender-light">{{ $pct }}%</span>
    </div>
    <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-tile">
        <div class="h-full rounded-full transition-all duration-300" style="width: {{ $pct }}%; background-color: {{ $savingGoal->status === 'completed' ? '#34D399' : $savingGoal->color_hex }};"></div>
    </div>
    @if ($savingGoal->notes)
        <p class="mt-4 rounded-xl bg-tile px-4 py-3 text-xs text-ink-secondary">{{ $savingGoal->notes }}</p>
    @endif
</div>

<div class="grid gap-6 lg:grid-cols-12">
    {{-- Form Setor / Tarik --}}
    <div class="dp-card p-6 lg:col-span-4">
        <h2 class="text-base font-semibold text-ink">Catat Setoran / Penarikan</h2>
        <form method="POST" action="{{ route('savings.deposits.store', $savingGoal) }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="dp-label">Aksi</label>
                <select name="direction" required class="dp-input">
                    <option value="deposit">Setor ke Tabungan</option>
                    <option value="withdraw">Tarik dari Tabungan</option>
                </select>
            </div>
            <div>
                <label class="dp-label">Nominal (Rp)</label>
                <input type="number" name="amount" min="1" step="1" required placeholder="250000" class="dp-input">
            </div>
            <div>
                <label class="dp-label">Hubungkan Dompet <span class="text-ink-muted">(opsional)</span></label>
                <select name="wallet_id" class="dp-input">
                    <option value="">Catat manual (tanpa ubah dompet)</option>
                    @foreach ($wallets as $w)
                        <option value="{{ $w->id }}">{{ $w->name }} ({{ rupiah($w->current_balance) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="dp-label">Tanggal</label>
                <input type="date" name="deposit_date" value="{{ now()->toDateString() }}" required class="dp-input">
            </div>
            <div>
                <label class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                <input type="text" name="notes" maxlength="255" class="dp-input">
            </div>
            <button type="submit" class="dp-btn-primary w-full py-2.5 text-xs">Simpan Catatan</button>
        </form>
    </div>

    {{-- Riwayat Setoran --}}
    <div class="dp-card p-6 lg:col-span-8">
        <h2 class="text-base font-semibold text-ink">Riwayat Setoran &amp; Penarikan</h2>
        @if ($deposits->isEmpty())
            <p class="py-12 text-center text-xs text-ink-muted">Belum ada riwayat setoran untuk target ini.</p>
        @else
            <div class="mt-4 space-y-2.5">
                @foreach ($deposits as $dep)
                    <div class="dp-tile flex flex-col justify-between gap-3 p-3.5 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-semibold text-ink">
                                {{ $dep->direction === 'deposit' ? 'Setoran Tabungan' : 'Penarikan Tabungan' }}
                                @if ($dep->wallet)
                                    <span class="font-normal text-ink-muted">&middot; {{ $dep->wallet->name }}</span>
                                @endif
                            </p>
                            <p class="mt-0.5 text-[11px] text-ink-muted">
                                {{ format_tanggal_id($dep->deposit_date) }}
                                @if ($dep->notes) &middot; {{ $dep->notes }} @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="text-xs font-bold {{ $dep->direction === 'deposit' ? 'text-income' : 'text-expense' }}">
                                {{ ($dep->direction === 'deposit' ? '+' : '-') . rupiah($dep->amount) }}
                            </span>
                            <form method="POST" action="{{ route('savings.deposits.destroy', [$savingGoal, $dep]) }}" onsubmit="return confirm('Batalkan catatan ini dan sesuaikan kembali saldo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-expense/30 bg-expense-soft px-2.5 py-1 text-[10px] font-medium text-expense hover:bg-expense hover:text-white">Batalkan</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $deposits->links('components.pagination') }}</div>
        @endif
    </div>
</div>

{{-- Modal Edit Target --}}
<div id="edit-goal-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
    <div class="dp-card w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-ink">Edit Target Tabungan</h3>
        <form method="POST" action="{{ route('savings.update', $savingGoal) }}" class="mt-4 space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label class="dp-label">Nama Target</label>
                <input type="text" name="name" value="{{ $savingGoal->name }}" required class="dp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Nominal Target (Rp)</label>
                    <input type="number" name="target_amount" value="{{ (float) $savingGoal->target_amount }}" min="1" step="1" required class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Status</label>
                    <select name="status" class="dp-input">
                        <option value="active" @selected($savingGoal->status === 'active')>Aktif</option>
                        <option value="paused" @selected($savingGoal->status === 'paused')>Dijeda</option>
                        <option value="completed" @selected($savingGoal->status === 'completed')>Tercapai</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Tenggat</label>
                    <input type="date" name="deadline" value="{{ $savingGoal->deadline?->toDateString() }}" class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Warna</label>
                    <input type="color" name="color_hex" value="{{ $savingGoal->color_hex }}" class="h-[42px] w-full cursor-pointer rounded-xl border border-line bg-tile p-1">
                </div>
            </div>
            <div>
                <label class="dp-label">Catatan</label>
                <textarea name="notes" rows="2" class="dp-input">{{ $savingGoal->notes }}</textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
