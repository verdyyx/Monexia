@extends('layouts.user')

@section('page_title', 'Analisis Keuangan')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Analisis Keuangan</h1>
        <p class="mt-1 text-sm text-ink-secondary">Tren bulanan, komposisi pengeluaran, perbandingan antar bulan, dan insight otomatis.</p>
    </div>

    <div class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
        <div class="inline-flex w-full justify-between rounded-full border border-line bg-card p-1 text-xs font-medium sm:w-auto sm:justify-start">
            @foreach ([3 => '3 Bln', 6 => '6 Bln', 12 => '12 Bln'] as $r => $lbl)
                <a href="{{ route('analysis.index', ['month' => $selectedMonth, 'range' => $r]) }}" class="flex-1 rounded-full px-3 py-1.5 text-center transition sm:flex-none {{ $rangeMonths === $r ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">{{ $lbl }}</a>
            @endforeach
        </div>

        <div class="inline-flex w-full items-center justify-between gap-1 rounded-full border border-line bg-card p-1 sm:w-auto sm:justify-start">
            <a href="{{ route('analysis.index', ['month' => $prevMonthParam, 'range' => $rangeMonths]) }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-ink-secondary hover:bg-tile hover:text-ink" aria-label="Bulan sebelumnya">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <span class="truncate px-3 text-xs font-medium text-ink">{{ $periodStart->locale('id')->translatedFormat('F Y') }}</span>
            <a href="{{ route('analysis.index', ['month' => $nextMonthParam, 'range' => $rangeMonths]) }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-ink-secondary hover:bg-tile hover:text-ink" aria-label="Bulan berikutnya">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>
    </div>
</div>

{{-- Perbandingan Antar Bulan --}}
<div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Pemasukan Bulan Ini</p>
        <p class="mt-1.5 text-2xl font-bold text-income" data-balance-value data-balance-real="{{ rupiah($monthIncome) }}" data-balance-mask="Rp ••••••">{{ rupiah($monthIncome) }}</p>
        <p class="mt-1 text-[11px] text-ink-secondary">
            @if ($incomeChangePct !== null)
                <span class="{{ $incomeChangePct >= 0 ? 'text-income' : 'text-expense' }}">{{ $incomeChangePct >= 0 ? '+' : '' }}{{ $incomeChangePct }}%</span>
            @else
                <span class="text-lavender-light">Baru bulan ini</span>
            @endif
            vs bulan lalu ({{ rupiah($prevIncome) }})
        </p>
    </div>

    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Pengeluaran Bulan Ini</p>
        <p class="mt-1.5 text-2xl font-bold text-expense" data-balance-value data-balance-real="{{ rupiah($monthExpense) }}" data-balance-mask="Rp ••••••">{{ rupiah($monthExpense) }}</p>
        <p class="mt-1 text-[11px] text-ink-secondary">
            @if ($expenseChangePct !== null)
                <span class="{{ $expenseChangePct <= 0 ? 'text-income' : 'text-expense' }}">{{ $expenseChangePct >= 0 ? '+' : '' }}{{ $expenseChangePct }}%</span>
            @else
                <span class="text-lavender-light">Baru bulan ini</span>
            @endif
            vs bulan lalu ({{ rupiah($prevExpense) }})
        </p>
    </div>

    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Arus Kas Bersih</p>
        <p class="mt-1.5 text-2xl font-bold {{ $monthNet >= 0 ? 'text-lavender-light' : 'text-expense' }}" data-balance-value data-balance-real="{{ rupiah($monthNet) }}" data-balance-mask="Rp ••••••">{{ rupiah($monthNet) }}</p>
        <p class="mt-1 text-[11px] text-ink-secondary">
            @if ($netChangePct !== null)
                <span class="{{ $netChangePct >= 0 ? 'text-income' : 'text-expense' }}">{{ $netChangePct >= 0 ? '+' : '' }}{{ $netChangePct }}%</span>
            @else
                <span class="text-ink-muted">Perubahan</span>
            @endif
            dari bulan lalu ({{ rupiah($prevNet) }})
        </p>
    </div>

    <div class="dp-card p-5">
        <p class="text-xs text-ink-muted">Rasio Sisa Dana</p>
        <p class="mt-1.5 text-2xl font-bold {{ $savingRate >= 20 ? 'text-income' : ($savingRate >= 0 ? 'text-warning' : 'text-expense') }}">{{ $savingRate }}%</p>
        <p class="mt-1 text-[11px] text-ink-muted">Target ideal minimal 20% pemasukan</p>
    </div>
</div>

{{-- Grid Grafik Utama --}}
<div class="mb-6 grid gap-6 lg:grid-cols-12">
    {{-- Grafik Tren Bulanan --}}
    <div class="dp-card p-6 lg:col-span-7">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-ink">Tren Pemasukan vs Pengeluaran</h2>
                <p class="text-xs text-ink-muted">Perbandingan {{ $rangeMonths }} bulan terakhir hingga {{ $periodStart->locale('id')->translatedFormat('M Y') }}</p>
            </div>
        </div>
        <div class="relative h-[230px] sm:h-[280px]">
            <canvas id="monthlyTrendChart"></canvas>
        </div>
    </div>

    {{-- Komposisi Pengeluaran --}}
    <div class="dp-card p-6 lg:col-span-5">
        <div class="mb-4">
            <h2 class="text-base font-semibold text-ink">Komposisi Pengeluaran</h2>
            <p class="text-xs text-ink-muted">Distribusi per kategori pada {{ $periodStart->locale('id')->translatedFormat('F Y') }}</p>
        </div>

        @if ($expenseBreakdown->isEmpty())
            <div class="flex h-[240px] items-center justify-center text-xs text-ink-muted">
                Belum ada pengeluaran pada bulan ini.
            </div>
        @else
            <div class="relative mx-auto h-[190px] max-w-[220px]">
                <canvas id="expenseDoughnutChart"></canvas>
            </div>

            <div class="mt-4 space-y-2">
                @foreach ($expenseBreakdown->take(5) as $item)
                    @php $pct = $monthExpense > 0 ? round(((float) $item->total / $monthExpense) * 100, 1) : 0; @endphp
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex min-w-0 items-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $item->color_hex }}"></span>
                            <span class="truncate text-ink-secondary">{{ $item->name }}</span>
                        </span>
                        <span class="shrink-0 font-medium text-ink">
                            {{ rupiah($item->total) }} <span class="text-[10px] text-ink-muted">({{ $pct }}%)</span>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Insight Berbasis Aturan --}}
<div class="dp-card p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-base font-semibold text-ink">Insight Keuangan Otomatis</h2>
            <p class="text-xs text-ink-muted">Evaluasi kondisi arus kas, pos pengeluaran dominan, anggaran, dan jatuh tempo hutang.</p>
        </div>
        <a href="{{ route('reports.index') }}" class="dp-btn-secondary py-2 text-xs">Buka Laporan PDF/Excel</a>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($insights as $ins)
            @php
                $badgeCls = match ($ins['tone']) {
                    'income' => 'border-income/30 bg-income-soft text-income',
                    'expense' => 'border-expense/30 bg-expense-soft text-expense',
                    'warning' => 'border-warning/30 bg-warning-soft text-warning',
                    default => 'border-lavender/30 bg-lavender-soft text-lavender-light',
                };
            @endphp
            <div class="dp-tile p-4">
                <span class="dp-badge mb-2.5 border text-[10px] {{ $badgeCls }}">{{ $ins['tag'] }}</span>
                <h3 class="text-sm font-semibold text-ink">{{ $ins['title'] }}</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-ink-secondary">{{ $ins['body'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.Chart === 'undefined') return;

    const trendCanvas = document.getElementById('monthlyTrendChart');
    if (trendCanvas) {
        new window.Chart(trendCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($trendLabels),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($trendIncome),
                        backgroundColor: 'rgba(52, 211, 153, 0.8)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($trendExpense),
                        backgroundColor: 'rgba(248, 113, 113, 0.8)',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#9C99AD', usePointStyle: true, pointStyle: 'circle', font: { family: 'Poppins', size: 11 } },
                    },
                    tooltip: {
                        backgroundColor: '#171622',
                        titleColor: '#F4F3F8',
                        bodyColor: '#C8BEF3',
                        borderColor: '#322F42',
                        borderWidth: 1,
                        callbacks: {
                            label: (item) => ` ${item.dataset.label}: ${window.formatRupiah(item.raw)}`,
                        },
                    },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#9C99AD', font: { family: 'Poppins', size: 11 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: {
                            color: '#6C6880',
                            font: { family: 'Poppins', size: 10 },
                            callback: (v) => v >= 1000000 ? 'Rp ' + (v / 1000000).toFixed(1) + 'jt' : 'Rp ' + Math.round(v / 1000) + 'rb',
                        },
                    },
                },
            },
        });
    }

    const doughnutCanvas = document.getElementById('expenseDoughnutChart');
    if (doughnutCanvas) {
        const items = @json($expenseBreakdown);
        new window.Chart(doughnutCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: items.map((i) => i.name),
                datasets: [{
                    data: items.map((i) => Number(i.total)),
                    backgroundColor: items.map((i) => i.color_hex || '#A99BE8'),
                    borderColor: '#12111A',
                    borderWidth: 3,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#171622',
                        titleColor: '#F4F3F8',
                        bodyColor: '#C8BEF3',
                        borderColor: '#322F42',
                        borderWidth: 1,
                        callbacks: {
                            label: (item) => ` ${item.label}: ${window.formatRupiah(item.raw)}`,
                        },
                    },
                },
            },
        });
    }
});
</script>
@endpush
