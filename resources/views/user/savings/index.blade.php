@extends('layouts.user')

@section('page_title', 'Target Tabungan')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Target Tabungan</h1>
        <p class="mt-1 text-sm text-ink-secondary">Tetapkan tujuan finansial, pantau progress, dan catat setoran rutin Anda.</p>
    </div>
    <button type="button" data-modal-open="add-goal-modal" class="dp-btn-primary py-2 text-xs">+ Target Baru</button>
</div>

{{-- Ringkasan Tabungan --}}
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Total Terkumpul</p>
        <p class="mt-1.5 text-2xl font-bold text-lavender-light" data-balance-value data-balance-real="{{ rupiah($totalSaved) }}" data-balance-mask="Rp ••••••">{{ rupiah($totalSaved) }}</p>
        <p class="mt-1 text-[11px] text-ink-muted">Dari target {{ rupiah($totalTarget) }}</p>
    </div>
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Progress Keseluruhan</p>
        <p class="mt-1.5 text-2xl font-bold text-ink">{{ $overallPercent }}%</p>
        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-tile">
            <div class="h-full rounded-full bg-lavender transition-all duration-300" style="width: {{ $overallPercent }}%"></div>
        </div>
    </div>
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Target Tercapai</p>
        <p class="mt-1.5 text-2xl font-bold text-income">{{ $completedCount }} <span class="text-sm font-normal text-ink-muted">/ {{ $goals->count() }} target</span></p>
        <p class="mt-1 text-[11px] text-ink-muted">Tetap konsisten menyisihkan dana</p>
    </div>
</div>

{{-- Grid Target Tabungan --}}
@if ($goals->isEmpty())
    <div class="dp-card p-12 text-center">
        <p class="text-sm font-medium text-ink">Belum ada target tabungan</p>
        <p class="mt-1 text-xs text-ink-muted">Buat target pertama Anda, misalnya Dana Darurat atau Liburan.</p>
        <button type="button" data-modal-open="add-goal-modal" class="dp-btn-primary mt-4 py-2 text-xs">+ Buat Target</button>
    </div>
@else
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($goals as $goal)
            @php
                $pct = $goal->progressPercent();
                $remaining = max(0, (float) $goal->target_amount - (float) $goal->current_amount);
                $statusBadge = match ($goal->status) {
                    'completed' => ['label' => 'Tercapai', 'class' => 'bg-income-soft text-income border-income/25'],
                    'paused' => ['label' => 'Dijeda', 'class' => 'bg-warning-soft text-warning border-warning/25'],
                    default => ['label' => 'Aktif', 'class' => 'bg-lavender-soft text-lavender-light border-lavender/25'],
                };
            @endphp
            <div class="dp-card flex flex-col justify-between p-5 transition hover:border-line-strong">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl" style="background-color: {{ $goal->color_hex }}22; color: {{ $goal->color_hex }};">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <a href="{{ route('savings.show', $goal) }}" class="block truncate text-sm font-semibold text-ink hover:text-lavender">{{ $goal->name }}</a>
                                <p class="text-[11px] text-ink-muted">
                                    @if ($goal->deadline)
                                        Tenggat: {{ format_tanggal_id($goal->deadline) }}
                                    @else
                                        Tanpa tenggat
                                    @endif
                                </p>
                            </div>
                        </div>
                        <span class="dp-badge shrink-0 border text-[10px] {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                    </div>

                    <div class="mt-5">
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-lg font-bold text-ink" data-balance-value data-balance-real="{{ rupiah($goal->current_amount) }}" data-balance-mask="Rp •••••">{{ rupiah($goal->current_amount) }}</span>
                            <span class="text-xs font-semibold text-lavender-light">{{ $pct }}%</span>
                        </div>
                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-tile">
                            <div class="h-full rounded-full transition-all duration-300" style="width: {{ $pct }}%; background-color: {{ $goal->status === 'completed' ? '#34D399' : $goal->color_hex }};"></div>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-[11px] text-ink-muted">
                            <span>Target: {{ rupiah($goal->target_amount) }}</span>
                            <span>{{ $remaining > 0 ? 'Kurang ' . rupiah($remaining) : 'Lunas 100%' }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t border-line pt-3.5">
                    <span class="text-[11px] text-ink-muted">{{ $goal->deposits_count }} riwayat</span>
                    <div class="flex items-center gap-2">
                        <button type="button" data-modal-open="deposit-goal-{{ $goal->id }}" class="rounded-full bg-lavender px-3 py-1.5 text-[11px] font-semibold text-canvas transition hover:bg-lavender-hover">+ Setor</button>
                        <a href="{{ route('savings.show', $goal) }}" class="rounded-full border border-line bg-tile px-3 py-1.5 text-[11px] font-medium text-ink-secondary transition hover:border-lavender/50 hover:text-ink">Detail</a>
                    </div>
                </div>
            </div>

            {{-- Modal Quick Setor --}}
            <div id="deposit-goal-{{ $goal->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                <div class="dp-card w-full max-w-md p-6">
                    <h3 class="text-base font-semibold text-ink">Setor Tabungan: {{ $goal->name }}</h3>
                    <form method="POST" action="{{ route('savings.deposits.store', $goal) }}" class="mt-4 space-y-3.5">
                        @csrf
                        <input type="hidden" name="direction" value="deposit">
                        <div>
                            <label class="dp-label">Nominal Setoran (Rp)</label>
                            <input type="number" name="amount" min="1" step="1" required placeholder="250000" class="dp-input">
                        </div>
                        <div>
                            <label class="dp-label">Ambil dari Dompet <span class="text-ink-muted">(opsional)</span></label>
                            <select name="wallet_id" class="dp-input">
                                <option value="">Catat manual (tanpa potong dompet)</option>
                                @foreach ($wallets as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }} ({{ rupiah($w->current_balance) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="dp-label">Tanggal Setor</label>
                            <input type="date" name="deposit_date" value="{{ now()->toDateString() }}" required class="dp-input">
                        </div>
                        <div>
                            <label class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                            <input type="text" name="notes" maxlength="255" placeholder="Sisihan gaji minggu ini" class="dp-input">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                            <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan Setoran</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- Modal Tambah Target --}}
<div id="add-goal-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
    <div class="dp-card w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-ink">Tambah Target Tabungan</h3>
        <form method="POST" action="{{ route('savings.store') }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="dp-label">Nama Target</label>
                <input type="text" name="name" required maxlength="120" placeholder="Contoh: Dana Darurat / Beli Motor" class="dp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Nominal Target (Rp)</label>
                    <input type="number" name="target_amount" min="1" step="1" required placeholder="10000000" class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Warna Progress</label>
                    <input type="color" name="color_hex" value="#A99BE8" class="h-[42px] w-full cursor-pointer rounded-xl border border-line bg-tile p-1">
                </div>
            </div>
            <div>
                <label class="dp-label">Tenggat Waktu <span class="text-ink-muted">(opsional)</span></label>
                <input type="date" name="deadline" class="dp-input">
            </div>
            <div>
                <label class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                <textarea name="notes" rows="2" maxlength="500" class="dp-input"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan Target</button>
            </div>
        </form>
    </div>
</div>
@endsection
