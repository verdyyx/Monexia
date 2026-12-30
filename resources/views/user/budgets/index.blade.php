@extends('layouts.user')

@section('page_title', 'Anggaran Bulanan')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Anggaran Bulanan</h1>
        <p class="mt-1 text-sm text-ink-secondary">Batasi pengeluaran per kategori untuk periode {{ $period->locale('id')->translatedFormat('F Y') }}.</p>
    </div>

    <div class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
        <div class="inline-flex w-full items-center justify-between gap-1 rounded-full border border-line bg-card p-1 sm:w-auto sm:justify-start">
            <a href="{{ route('budgets.index', ['month' => $prevMonthParam]) }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-ink-secondary hover:bg-tile hover:text-ink" aria-label="Bulan sebelumnya">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <span class="truncate px-3 text-xs font-medium text-ink">{{ $period->locale('id')->translatedFormat('F Y') }}</span>
            <a href="{{ route('budgets.index', ['month' => $nextMonthParam]) }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-ink-secondary hover:bg-tile hover:text-ink" aria-label="Bulan berikutnya">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        <div class="flex gap-2">
            <form method="POST" action="{{ route('budgets.copy-prev') }}" class="flex-1 sm:flex-none">
                @csrf
                <input type="hidden" name="month" value="{{ $period->month }}">
                <input type="hidden" name="year" value="{{ $period->year }}">
                <button type="submit" class="dp-btn-secondary w-full py-2 text-xs sm:w-auto">Salin Bulan Lalu</button>
            </form>

            @if ($availableCategories->isNotEmpty())
                <button type="button" data-modal-open="add-budget-modal" class="dp-btn-primary flex-1 py-2 text-xs sm:flex-none">+ Atur Anggaran</button>
            @endif
        </div>
    </div>
</div>

{{-- Banner Peringatan Anggaran --}}
@if ($overCount > 0 || $warningCount > 0)
    <div class="mb-6 flex items-start gap-3 rounded-2xl border {{ $overCount > 0 ? 'border-expense/35 bg-expense-soft text-expense' : 'border-warning/35 bg-warning-soft text-warning' }} px-4 py-3.5 text-xs">
        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <div>
            <p class="font-semibold">Peringatan Batas Anggaran</p>
            <p class="mt-0.5 opacity-90">
                @if ($overCount > 0)
                    <strong>{{ $overCount }} kategori melewati batas</strong> anggaran bulan ini.
                @endif
                @if ($warningCount > 0)
                    <strong>{{ $warningCount }} kategori hampir mencapai batas</strong> peringatan.
                @endif
            </p>
        </div>
    </div>
@endif

{{-- Ringkasan Total --}}
@php
    $totalPercent = $totalLimit > 0 ? round(($totalSpent / $totalLimit) * 100, 1) : 0;
@endphp
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Total Batas Anggaran</p>
        <p class="mt-1.5 text-2xl font-bold text-ink">{{ rupiah($totalLimit) }}</p>
    </div>
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Sudah Terpakai</p>
        <p class="mt-1.5 text-2xl font-bold {{ $totalPercent >= 100 ? 'text-expense' : ($totalPercent >= 80 ? 'text-warning' : 'text-income') }}">{{ rupiah($totalSpent) }}</p>
    </div>
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Pemakaian Keseluruhan</p>
        <p class="mt-1.5 text-2xl font-bold text-ink">{{ $totalPercent }}%</p>
        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-tile">
            <div class="h-full rounded-full transition-all duration-300 {{ $totalPercent >= 100 ? 'bg-expense' : ($totalPercent >= 80 ? 'bg-warning' : 'bg-income') }}" style="width: {{ min(100, $totalPercent) }}%"></div>
        </div>
    </div>
</div>

{{-- Daftar Anggaran Per Kategori --}}
@if ($budgets->isEmpty())
    <div class="dp-card p-12 text-center">
        <p class="text-sm font-medium text-ink">Belum ada anggaran untuk {{ $period->locale('id')->translatedFormat('F Y') }}</p>
        <p class="mt-1 text-xs text-ink-muted">Tambahkan anggaran baru atau salin pengaturan dari bulan sebelumnya.</p>
        @if ($availableCategories->isNotEmpty())
            <button type="button" data-modal-open="add-budget-modal" class="dp-btn-primary mt-4 py-2 text-xs">+ Atur Anggaran</button>
        @endif
    </div>
@else
    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($budgets as $budget)
            @php
                $barColor = match ($budget->alert_level) {
                    'over' => '#F87171',
                    'warning' => '#FBBF24',
                    default => '#34D399',
                };
                $badgeMeta = match ($budget->alert_level) {
                    'over' => ['label' => 'Melewati Batas', 'class' => 'border-expense/30 bg-expense-soft text-expense'],
                    'warning' => ['label' => 'Hampir Habis', 'class' => 'border-warning/30 bg-warning-soft text-warning'],
                    default => ['label' => 'Aman', 'class' => 'border-income/30 bg-income-soft text-income'],
                };
            @endphp
            <div class="dp-card p-5 {{ $budget->alert_level === 'over' ? 'border-expense/40' : ($budget->alert_level === 'warning' ? 'border-warning/35' : '') }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-bold" style="background-color: {{ $budget->category?->color_hex ?? '#A99BE8' }}22; color: {{ $budget->category?->color_hex ?? '#A99BE8' }};">
                            {{ strtoupper(substr($budget->category?->name ?? 'A', 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-semibold text-ink">{{ $budget->category?->name ?? '-' }}</h2>
                            <p class="text-[11px] text-ink-muted">Peringatan di {{ $budget->alert_threshold }}%</p>
                        </div>
                    </div>
                    <span class="dp-badge shrink-0 border text-[10px] {{ $badgeMeta['class'] }}">{{ $badgeMeta['label'] }}</span>
                </div>

                <div class="mt-4">
                    <div class="flex items-baseline justify-between text-xs">
                        <span class="font-semibold text-ink">{{ rupiah($budget->spent_amount) }} <span class="font-normal text-ink-muted">/ {{ rupiah($budget->limit_amount) }}</span></span>
                        <span class="font-bold" style="color: {{ $barColor }};">{{ $budget->usage_percent }}%</span>
                    </div>
                    <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-tile">
                        <div class="h-full rounded-full transition-all duration-300" style="width: {{ min(100, $budget->usage_percent) }}%; background-color: {{ $barColor }};"></div>
                    </div>
                    <p class="mt-2 text-[11px] {{ $budget->remaining_amount < 0 ? 'text-expense' : 'text-ink-muted' }}">
                        @if ($budget->remaining_amount < 0)
                            Melebihi anggaran sebesar <strong>{{ rupiah(abs($budget->remaining_amount)) }}</strong>
                        @else
                            Sisa anggaran: <strong>{{ rupiah($budget->remaining_amount) }}</strong>
                        @endif
                    </p>
                </div>

                <div class="mt-4 flex justify-end gap-2 border-t border-line pt-3">
                    <button type="button" data-modal-open="edit-budget-{{ $budget->id }}" class="rounded-lg border border-line bg-tile px-3 py-1 text-[11px] font-medium text-lavender-light hover:border-lavender/50">Ubah</button>
                    <form method="POST" action="{{ route('budgets.destroy', $budget) }}" onsubmit="return confirm('Hapus anggaran ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-expense/30 bg-expense-soft px-3 py-1 text-[11px] font-medium text-expense hover:bg-expense hover:text-white">Hapus</button>
                    </form>
                </div>
            </div>

            {{-- Modal Edit Anggaran --}}
            <div id="edit-budget-{{ $budget->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                <div class="dp-card w-full max-w-md p-6">
                    <h3 class="text-base font-semibold text-ink">Ubah Anggaran: {{ $budget->category?->name }}</h3>
                    <form method="POST" action="{{ route('budgets.update', $budget) }}" class="mt-4 space-y-3.5">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="dp-label">Batas Anggaran (Rp)</label>
                            <input type="number" name="limit_amount" value="{{ (float) $budget->limit_amount }}" min="1" step="1" required class="dp-input">
                        </div>
                        <div>
                            <label class="dp-label">Ambang Peringatan (%)</label>
                            <input type="number" name="alert_threshold" value="{{ $budget->alert_threshold }}" min="10" max="99" required class="dp-input">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                            <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- Modal Tambah Anggaran --}}
@if ($availableCategories->isNotEmpty())
    <div id="add-budget-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
        <div class="dp-card w-full max-w-md p-6">
            <h3 class="text-base font-semibold text-ink">Atur Anggaran Baru</h3>
            <p class="mt-0.5 text-xs text-ink-secondary">Periode: {{ $period->locale('id')->translatedFormat('F Y') }}</p>
            <form method="POST" action="{{ route('budgets.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <input type="hidden" name="month" value="{{ $period->month }}">
                <input type="hidden" name="year" value="{{ $period->year }}">
                <div>
                    <label class="dp-label">Kategori Pengeluaran</label>
                    <select name="category_id" required class="dp-input">
                        @foreach ($availableCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="dp-label">Batas Anggaran (Rp)</label>
                    <input type="number" name="limit_amount" min="1" step="1" required placeholder="1000000" class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Ambang Peringatan (%)</label>
                    <input type="number" name="alert_threshold" value="80" min="10" max="99" required class="dp-input">
                    <p class="mt-1 text-[10px] text-ink-muted">Peringatan kuning muncul saat pemakaian mencapai persentase ini.</p>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                    <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan Anggaran</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
