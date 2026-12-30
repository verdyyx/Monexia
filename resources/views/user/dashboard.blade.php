@extends('layouts.user')

@section('page_title', 'Dashboard')

@section('content')
{{-- Header Judul + Pemilih Bulan --}}
<div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Dashboard</h1>
        <p class="mt-0.5 text-xs text-ink-secondary sm:text-sm">Ringkasan arus kas dan saldo pribadi Anda untuk {{ $periodStart->locale('id')->translatedFormat('F Y') }}</p>
    </div>

    <div class="inline-flex w-full items-center justify-between gap-1 rounded-full border border-line bg-card p-1 sm:w-auto sm:justify-start">
        <a href="{{ route('dashboard', ['month' => $prevMonthParam]) }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-ink-secondary transition hover:bg-tile hover:text-ink" title="Bulan sebelumnya" aria-label="Bulan sebelumnya">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <span class="truncate px-2 text-xs font-medium text-ink sm:px-3">
            {{ $periodStart->locale('id')->translatedFormat('d M') }} – {{ $periodEnd->locale('id')->translatedFormat('d M Y') }}
        </span>
        <a href="{{ route('dashboard', ['month' => $nextMonthParam]) }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-ink-secondary transition hover:bg-tile hover:text-ink" title="Bulan berikutnya" aria-label="Bulan berikutnya">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
    </div>
</div>

{{-- Hero Saldo Besar + Tombol Aksi (Sesuai Referensi) --}}
<div class="mb-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
        <div class="flex items-center gap-2.5 sm:gap-3">
            <p
                class="min-w-0 break-words text-[26px] font-bold leading-tight tracking-tight text-ink tabular-nums min-[390px]:text-3xl sm:text-5xl"
                data-balance-value
                data-balance-real="{{ rupiah($totalBalance) }}"
                data-balance-mask="Rp ••••••••"
            >
                {{ rupiah($totalBalance) }}
            </p>
            <button
                type="button"
                data-balance-toggle
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-line bg-card text-ink-secondary transition hover:border-lavender/50 hover:text-ink"
                title="Sembunyikan atau tampilkan saldo"
                aria-label="Sembunyikan atau tampilkan saldo"
            >
                <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
            </button>
        </div>

        <p class="mt-2 text-xs text-ink-secondary">
            @if ($latestTx)
                Transaksi terakhir:
                <span class="font-medium {{ $latestTx->type === 'income' ? 'text-income' : 'text-expense' }}" data-balance-value data-balance-real="{{ ($latestTx->type === 'income' ? '+' : '-') . rupiah($latestTx->amount) }}" data-balance-mask="••••">
                    {{ ($latestTx->type === 'income' ? '+' : '-') . rupiah($latestTx->amount) }}
                </span>
                {{ $latestTx->title }} &middot; {{ format_tanggal_id($latestTx->transaction_date) }}
            @else
                Belum ada transaksi tercatat. Yuk catat transaksi pertama Anda!
            @endif
        </p>
    </div>

    <div class="grid w-full grid-cols-2 items-center gap-2.5 sm:flex sm:w-auto sm:flex-wrap">
        <a href="{{ route('wallets.index') }}#pindah-dana" class="dp-btn-secondary w-full py-2.5 text-xs sm:w-auto sm:text-sm">
            <svg class="h-4 w-4 shrink-0 text-lavender" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10h14l-4-4"/><path d="M17 14H3l4 4"/></svg>
            <span class="truncate">Pindah Dana</span>
        </a>
        <a href="{{ route('transactions.create') }}" class="dp-btn-primary w-full py-2.5 text-xs sm:w-auto sm:text-sm">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span class="truncate">Tambah</span><span class="hidden sm:inline"> Transaksi</span>
        </a>
    </div>
</div>

{{-- Peringatan Anggaran Bulan Ini --}}
@if ($budgetAlerts->isNotEmpty())
    @php $hasOver = $budgetAlerts->contains(fn ($a) => $a['level'] === 'over'); @endphp
    <a href="{{ route('budgets.index', ['month' => $selectedMonth]) }}" class="mb-5 flex flex-wrap items-center justify-between gap-2 rounded-2xl border {{ $hasOver ? 'border-expense/35 bg-expense-soft text-expense' : 'border-warning/35 bg-warning-soft text-warning' }} px-4 py-3 text-xs transition hover:opacity-95">
        <span class="flex items-center gap-2 font-medium">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <span>
                Peringatan Anggaran:
                @foreach ($budgetAlerts->take(2) as $al)
                    <strong>{{ $al['category'] }}</strong> ({{ $al['percent'] }}%){{ !$loop->last ? ',' : '' }}
                @endforeach
                @if ($budgetAlerts->count() > 2) dan {{ $budgetAlerts->count() - 2 }} lainnya @endif
            </span>
        </span>
        <span class="font-semibold underline">Kelola Anggaran &rarr;</span>
    </a>
@endif

{{-- Strip Ringkasan 4 KPI Bulan Ini --}}
<div class="mb-5 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4">
    <a href="{{ route('transactions.index', ['type' => 'income']) }}" class="dp-card min-w-0 p-3.5 transition hover:border-line-strong sm:p-4">
        <p class="truncate text-[11px] font-medium text-ink-muted">Pemasukan</p>
        <p class="mt-1.5 truncate text-sm font-bold text-income tabular-nums min-[400px]:text-base sm:text-xl" data-balance-value data-balance-real="{{ rupiah($monthIncome) }}" data-balance-mask="Rp ••••••">{{ rupiah($monthIncome) }}</p>
    </a>
    <a href="{{ route('transactions.index', ['type' => 'expense']) }}" class="dp-card min-w-0 p-3.5 transition hover:border-line-strong sm:p-4">
        <p class="truncate text-[11px] font-medium text-ink-muted">Pengeluaran</p>
        <p class="mt-1.5 truncate text-sm font-bold text-expense tabular-nums min-[400px]:text-base sm:text-xl" data-balance-value data-balance-real="{{ rupiah($monthExpense) }}" data-balance-mask="Rp ••••••">{{ rupiah($monthExpense) }}</p>
    </a>
    <a href="{{ route('savings.index') }}" class="dp-card min-w-0 p-3.5 transition hover:border-lavender/40 sm:p-4">
        <p class="truncate text-[11px] font-medium text-ink-muted">Total Tabungan</p>
        <p class="mt-1.5 truncate text-sm font-bold text-lavender-light tabular-nums min-[400px]:text-base sm:text-xl" data-balance-value data-balance-real="{{ rupiah($totalSavings) }}" data-balance-mask="Rp ••••••">{{ rupiah($totalSavings) }}</p>
    </a>
    <a href="{{ route('debts.index', ['type' => 'payable']) }}" class="dp-card min-w-0 p-3.5 transition hover:border-warning/40 sm:p-4">
        <p class="truncate text-[11px] font-medium text-ink-muted">Sisa Hutang</p>
        <p class="mt-1.5 truncate text-sm font-bold text-warning tabular-nums min-[400px]:text-base sm:text-xl" data-balance-value data-balance-real="{{ rupiah($monthlyDebtRemaining) }}" data-balance-mask="Rp ••••••">{{ rupiah($monthlyDebtRemaining) }}</p>
    </a>
</div>

{{-- Bento Grid 3 Kolom (Sesuai Referensi) --}}
<div class="grid gap-5 xl:grid-cols-12">
    {{-- Kolom 1: Dompet Saya + Kartu Dompet Utama --}}
    <div class="flex flex-col gap-5 xl:col-span-4">
        <div class="dp-card p-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-ink">Dompet Saya</h2>
                    <p class="text-[11px] text-ink-muted">{{ $wallets->count() }} akun aktif</p>
                </div>
                <a href="{{ route('wallets.index') }}" class="rounded-full border border-line bg-tile px-3 py-1.5 text-[11px] font-medium text-ink-secondary transition hover:border-lavender/50 hover:text-ink">Kelola</a>
            </div>

            @if ($wallets->isEmpty())
                <div class="dp-tile p-6 text-center">
                    <p class="text-xs text-ink-muted">Belum ada dompet.</p>
                    <a href="{{ route('wallets.index') }}" class="mt-2 inline-block text-xs font-medium text-lavender hover:underline">+ Buat dompet pertama</a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                    @foreach ($wallets->take(4) as $wallet)
                        <div class="dp-tile min-w-0 p-3 transition hover:border-line-strong sm:p-3.5">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full" style="background-color: {{ $wallet->color_hex }}22; color: {{ $wallet->color_hex }};">
                                    @if ($wallet->type === 'bank')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 20 7 4 7"/></svg>
                                    @elseif ($wallet->type === 'ewallet')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                    @else
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                                    @endif
                                </span>
                                @if ($wallet->is_primary)
                                    <span class="rounded-full bg-lavender-soft px-2 py-0.5 text-[9px] font-semibold text-lavender-light">Utama</span>
                                @endif
                            </div>
                            <p class="truncate text-xs font-semibold text-ink" data-balance-value data-balance-real="{{ rupiah($wallet->current_balance) }}" data-balance-mask="Rp •••••">{{ rupiah($wallet->current_balance) }}</p>
                            <p class="mt-0.5 truncate text-[11px] text-ink-muted">{{ $wallet->name }} &middot; {{ $wallet->typeLabel() }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kartu Dompet Utama (Gradien Ungu Khas Referensi) --}}
        <div class="dp-card p-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-ink">Kartu Utama</h2>
                    <p class="text-[11px] text-ink-muted">{{ $primaryWallet?->provider_name ?: 'Dompet prioritas' }}</p>
                </div>
                <a href="{{ route('wallets.index') }}#pindah-dana" class="rounded-full border border-line bg-tile px-3 py-1.5 text-[11px] font-medium text-ink-secondary transition hover:border-lavender/50 hover:text-ink">Transfer</a>
            </div>

            @if ($primaryWallet)
                <div class="wallet-gradient-card relative overflow-hidden rounded-2xl p-5 text-white shadow-xl shadow-black/40">
                    <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="flex items-center justify-between">
                        <svg class="h-5 w-5 text-white/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.86a10 10 0 0 1 14 0"/><path d="M8.5 16.43a5 5 0 0 1 7 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
                        <span class="text-xs font-semibold tracking-wide">{{ $primaryWallet->provider_name ?: $primaryWallet->typeLabel() }}</span>
                    </div>

                    <p class="mt-6 font-mono text-sm tracking-[0.18em] text-white/90">
                        •••• &nbsp;•••• &nbsp;•••• &nbsp;{{ $primaryWallet->account_last4 ?: '0000' }}
                    </p>

                    <div class="mt-5 flex flex-wrap items-end justify-between gap-2 rounded-xl bg-white/15 px-3.5 py-2.5 backdrop-blur-md">
                        <div class="min-w-0">
                            <p class="text-[10px] text-white/75">Pemilik</p>
                            <p class="truncate text-xs font-semibold">{{ auth()->user()->name }}</p>
                        </div>
                        <div class="text-left sm:text-right">
                            <p class="text-[10px] text-white/75">Saldo</p>
                            <p class="text-xs font-bold tabular-nums" data-balance-value data-balance-real="{{ rupiah($primaryWallet->current_balance) }}" data-balance-mask="Rp •••••">{{ rupiah($primaryWallet->current_balance) }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="dp-tile p-6 text-center text-xs text-ink-muted">
                    Tambahkan dompet untuk menampilkan kartu utama Anda.
                </div>
            @endif
        </div>
    </div>

    {{-- Kolom 2: Grafik Aktivitas + Kartu Insight --}}
    <div class="flex flex-col gap-5 xl:col-span-4">
        <div class="dp-card flex flex-1 flex-col p-5">
            <div class="mb-3 flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-ink">Aktivitas</h2>
                    <p class="mt-0.5 text-[11px] text-ink-secondary">
                        Arus kas bersih
                        <span class="ml-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $deltaPercent >= 0 ? 'bg-income-soft text-income' : 'bg-expense-soft text-expense' }}">
                            {{ $deltaPercent >= 0 ? '+' : '' }}{{ $deltaPercent }}%
                        </span>
                        dari bulan lalu
                    </p>
                </div>

                <div class="inline-flex rounded-full border border-line bg-tile p-0.5">
                    <button type="button" data-chart-mode="line" class="rounded-full bg-lavender p-1.5 text-canvas transition" title="Grafik Garis" aria-label="Grafik Garis">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m3 17 6-6 4 4 8-8"/></svg>
                    </button>
                    <button type="button" data-chart-mode="bar" class="rounded-full p-1.5 text-ink-secondary transition hover:text-ink" title="Grafik Batang" aria-label="Grafik Batang">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="6" y1="20" x2="6" y2="14"/><line x1="12" y1="20" x2="12" y2="6"/><line x1="18" y1="20" x2="18" y2="10"/></svg>
                    </button>
                </div>
            </div>

            <div class="relative mt-2 h-[220px] flex-1 sm:h-[250px]">
                <canvas id="dashboardActivityChart"></canvas>
            </div>
        </div>

        {{-- Kartu Insight Berbasis Aturan --}}
        <div class="dp-card bg-grid-pattern relative overflow-hidden p-6 text-center">
            <div class="mx-auto mb-3.5 flex h-12 w-12 items-center justify-center rounded-full border border-lavender/35 bg-lavender-soft text-lavender shadow-lavender-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v4"/><path d="m16.2 7.8 2.9-2.9"/><path d="M18 12h4"/><path d="m16.2 16.2 2.9 2.9"/><path d="M12 18v4"/><path d="m4.9 19.1 2.9-2.9"/><path d="M2 12h4"/><path d="m4.9 4.9 2.9 2.9"/>
                </svg>
            </div>
            <span class="dp-badge mb-2 border {{ $insight['tone'] === 'expense' ? 'border-expense/30 bg-expense-soft text-expense' : ($insight['tone'] === 'warning' ? 'border-warning/30 bg-warning-soft text-warning' : ($insight['tone'] === 'income' ? 'border-income/30 bg-income-soft text-income' : 'border-lavender/30 bg-lavender-soft text-lavender-light')) }}">
                Insight Keuangan
            </span>
            <h3 class="text-sm font-semibold text-ink">{{ $insight['title'] }}</h3>
            <p class="mx-auto mt-1.5 max-w-xs text-xs leading-relaxed text-ink-secondary">{{ $insight['body'] }}</p>
            <a href="{{ route('analysis.index', ['month' => $selectedMonth]) }}" class="dp-btn-secondary mt-4 px-5 py-2 text-xs">
                Lihat Analisis Lengkap
            </a>
        </div>
    </div>

    {{-- Kolom 3: Target Tabungan + Transaksi Terbaru --}}
    <div class="flex flex-col gap-5 xl:col-span-4">
        {{-- Ringkasan Target Tabungan --}}
        <div class="dp-card p-5">
            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-ink">Target Tabungan</h2>
                    <p class="text-[11px] text-ink-muted">Sisihkan rutin agar target tercapai</p>
                </div>
                <a href="{{ route('savings.index') }}" class="rounded-full border border-line bg-tile px-3 py-1.5 text-[11px] font-medium text-ink-secondary transition hover:border-lavender/50 hover:text-ink">Kelola</a>
            </div>

            <p class="text-2xl font-bold text-ink" data-balance-value data-balance-real="{{ rupiah($totalSavings) }}" data-balance-mask="Rp ••••••••">{{ rupiah($totalSavings) }}</p>
            <p class="text-[11px] text-ink-muted">Total saldo tabungan terkumpul</p>

            @if ($savingGoals->isEmpty())
                <a href="{{ route('savings.index') }}" class="mt-4 block rounded-xl bg-tile px-3 py-4 text-center text-xs text-lavender hover:underline">+ Buat target tabungan pertama</a>
            @else
                <div class="mt-4 grid grid-cols-2 gap-2.5 min-[420px]:grid-cols-3">
                    @foreach ($savingGoals->take(3) as $goal)
                        <a href="{{ route('savings.show', $goal) }}" class="dp-tile flex min-w-0 flex-col items-center p-2.5 text-center transition hover:border-lavender/40 sm:p-3">
                            <span class="mb-2 flex h-9 w-9 items-center justify-center rounded-full" style="background-color: {{ $goal->color_hex }}24; color: {{ $goal->color_hex }};">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </span>
                            <p class="w-full truncate text-[11px] font-medium text-ink">{{ $goal->name }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold text-lavender-light">{{ $goal->progressPercent() }}%</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Transaksi Terbaru dengan Tab Filter --}}
        <div class="dp-card flex flex-1 flex-col p-5" data-tx-tab-group>
            <div class="mb-3 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-ink">Transaksi Terbaru</h2>
                    <p class="text-[11px] text-ink-muted">Riwayat pemasukan &amp; pengeluaran</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-medium text-lavender hover:underline">Semua</a>
            </div>

            <div class="mb-4 inline-flex self-start rounded-full border border-line bg-tile p-1 text-[11px] font-medium">
                <button type="button" data-tx-tab="all" class="rounded-full bg-lavender px-3 py-1 text-canvas transition">Semua</button>
                <button type="button" data-tx-tab="income" class="rounded-full px-3 py-1 text-ink-secondary transition hover:text-ink">Masuk</button>
                <button type="button" data-tx-tab="expense" class="rounded-full px-3 py-1 text-ink-secondary transition hover:text-ink">Keluar</button>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="flex flex-1 flex-col items-center justify-center py-8 text-center">
                    <p class="text-xs text-ink-muted">Belum ada transaksi.</p>
                    <a href="{{ route('transactions.create') }}" class="mt-2 text-xs font-medium text-lavender hover:underline">+ Tambah transaksi</a>
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach ($recentTransactions as $tx)
                        <div data-tx-row="{{ $tx->type }}" class="flex items-center justify-between gap-3 rounded-xl px-2 py-2 transition hover:bg-tile/70">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-bold" style="background-color: {{ $tx->category?->color_hex ?? '#A99BE8' }}22; color: {{ $tx->category?->color_hex ?? '#A99BE8' }};">
                                    {{ strtoupper(substr($tx->category?->name ?? 'T', 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-medium text-ink">{{ $tx->title }}</p>
                                    <p class="truncate text-[10px] text-ink-muted">{{ $tx->category?->name ?? '-' }} &middot; {{ format_tanggal_id($tx->transaction_date, 'd M') }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 text-[11px] font-semibold tabular-nums sm:text-xs {{ $tx->type === 'income' ? 'text-income' : 'text-expense' }}" data-balance-value data-balance-real="{{ ($tx->type === 'income' ? '+' : '-') . rupiah($tx->amount) }}" data-balance-mask="••••">
                                {{ ($tx->type === 'income' ? '+' : '-') . rupiah($tx->amount) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('dashboardActivityChart');
    if (!canvas || typeof window.Chart === 'undefined') return;

    const labels = @json($chartLabels);
    const incomeData = @json($chartIncome);
    const expenseData = @json($chartExpense);

    const ctx = canvas.getContext('2d');
    const lavenderGrad = ctx.createLinearGradient(0, 0, 0, 230);
    lavenderGrad.addColorStop(0, 'rgba(169, 155, 232, 0.36)');
    lavenderGrad.addColorStop(1, 'rgba(169, 155, 232, 0.0)');

    const redGrad = ctx.createLinearGradient(0, 0, 0, 230);
    redGrad.addColorStop(0, 'rgba(248, 113, 113, 0.22)');
    redGrad.addColorStop(1, 'rgba(248, 113, 113, 0.0)');

    let chartInstance = null;

    function renderChart(mode) {
        if (chartInstance) chartInstance.destroy();

        chartInstance = new window.Chart(ctx, {
            type: mode,
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        borderColor: '#A99BE8',
                        backgroundColor: mode === 'line' ? lavenderGrad : 'rgba(169, 155, 232, 0.78)',
                        borderWidth: mode === 'line' ? 2.2 : 0,
                        borderRadius: mode === 'bar' ? 4 : 0,
                        fill: mode === 'line',
                        tension: 0.38,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#F4F3F8',
                        pointHoverBorderColor: '#A99BE8',
                        pointHoverBorderWidth: 2,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        borderColor: '#F87171',
                        backgroundColor: mode === 'line' ? redGrad : 'rgba(248, 113, 113, 0.75)',
                        borderWidth: mode === 'line' ? 2 : 0,
                        borderRadius: mode === 'bar' ? 4 : 0,
                        fill: mode === 'line',
                        tension: 0.38,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#F4F3F8',
                        pointHoverBorderColor: '#F87171',
                        pointHoverBorderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#9C99AD',
                            boxWidth: 8,
                            boxHeight: 8,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { family: 'Poppins', size: 11 },
                        },
                    },
                    tooltip: {
                        backgroundColor: '#171622',
                        titleColor: '#F4F3F8',
                        bodyColor: '#C8BEF3',
                        borderColor: '#322F42',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: (item) => ` ${item.dataset.label}: ${window.formatRupiah(item.raw)}`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#6C6880',
                            font: { family: 'Poppins', size: 10 },
                            maxTicksLimit: 7,
                        },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: {
                            color: '#6C6880',
                            font: { family: 'Poppins', size: 10 },
                            maxTicksLimit: 5,
                            callback: (val) => {
                                if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(val % 1000000 === 0 ? 0 : 1) + 'jt';
                                if (val >= 1000) return 'Rp ' + Math.round(val / 1000) + 'rb';
                                return 'Rp ' + val;
                            },
                        },
                    },
                },
            },
        });
    }

    renderChart('line');

    document.querySelectorAll('[data-chart-mode]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-chart-mode');
            document.querySelectorAll('[data-chart-mode]').forEach((b) => {
                const active = b === btn;
                b.classList.toggle('bg-lavender', active);
                b.classList.toggle('text-canvas', active);
                b.classList.toggle('text-ink-secondary', !active);
            });
            renderChart(mode);
        });
    });
});
</script>
@endpush
