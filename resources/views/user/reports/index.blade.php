@extends('layouts.user')

@section('page_title', 'Laporan Keuangan')

@section('content')
@php
    $exportParams = [
        'date_from' => $dateFrom,
        'date_to' => $dateTo,
        'type' => $type,
        'wallet_id' => $walletId,
        'category_id' => $categoryId,
    ];
@endphp

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Laporan Keuangan</h1>
        <p class="mt-1 text-sm text-ink-secondary">Filter periode transaksi, pratinjau hasil, lalu unduh dalam format PDF atau Excel.</p>
    </div>

    <div class="grid w-full grid-cols-2 gap-2.5 sm:flex sm:w-auto sm:flex-wrap">
        <a href="{{ route('reports.pdf', $exportParams) }}" class="dp-btn-secondary w-full py-2 text-xs sm:w-auto">
            <svg class="h-4 w-4 shrink-0 text-expense" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
            Unduh PDF
        </a>
        <a href="{{ route('reports.excel', $exportParams) }}" class="dp-btn-primary w-full py-2 text-xs sm:w-auto">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
            Unduh Excel
        </a>
    </div>
</div>

{{-- Filter Periode --}}
<form method="GET" action="{{ route('reports.index') }}" class="dp-card mb-6 p-5">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="dp-label">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" required class="dp-input py-2 text-xs">
        </div>
        <div>
            <label class="dp-label">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" required class="dp-input py-2 text-xs">
        </div>
        <div>
            <label class="dp-label">Jenis</label>
            <select name="type" class="dp-input py-2 text-xs">
                <option value="all" @selected($type === 'all')>Semua Jenis</option>
                <option value="income" @selected($type === 'income')>Pemasukan</option>
                <option value="expense" @selected($type === 'expense')>Pengeluaran</option>
            </select>
        </div>
        <div>
            <label class="dp-label">Dompet</label>
            <select name="wallet_id" class="dp-input py-2 text-xs">
                <option value="">Semua Dompet</option>
                @foreach ($wallets as $w)
                    <option value="{{ $w->id }}" @selected($walletId == $w->id)>{{ $w->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="dp-label">Kategori</label>
            <select name="category_id" class="dp-input py-2 text-xs">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected($categoryId == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-3.5">
        <div class="flex flex-wrap gap-2 text-[11px]">
            <a href="{{ route('reports.index', ['date_from' => now()->startOfMonth()->toDateString(), 'date_to' => now()->endOfMonth()->toDateString()]) }}" class="rounded-full border border-line bg-tile px-3 py-1 text-ink-secondary hover:text-ink">Bulan Ini</a>
            <a href="{{ route('reports.index', ['date_from' => now()->subMonth()->startOfMonth()->toDateString(), 'date_to' => now()->subMonth()->endOfMonth()->toDateString()]) }}" class="rounded-full border border-line bg-tile px-3 py-1 text-ink-secondary hover:text-ink">Bulan Lalu</a>
            <a href="{{ route('reports.index', ['date_from' => now()->subMonths(2)->startOfMonth()->toDateString(), 'date_to' => now()->endOfMonth()->toDateString()]) }}" class="rounded-full border border-line bg-tile px-3 py-1 text-ink-secondary hover:text-ink">3 Bulan Terakhir</a>
        </div>
        <button type="submit" class="dp-btn-secondary py-2 text-xs">Tampilkan Laporan</button>
    </div>
</form>

{{-- Ringkasan KPI --}}
<div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Total Pemasukan</p>
        <p class="mt-1 text-xl font-bold text-income">{{ rupiah($totalIncome) }}</p>
    </div>
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Total Pengeluaran</p>
        <p class="mt-1 text-xl font-bold text-expense">{{ rupiah($totalExpense) }}</p>
    </div>
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Selisih Bersih</p>
        <p class="mt-1 text-xl font-bold {{ $netAmount >= 0 ? 'text-lavender-light' : 'text-expense' }}">{{ rupiah($netAmount) }}</p>
    </div>
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Jumlah Transaksi</p>
        <p class="mt-1 text-xl font-bold text-ink">{{ $totalCount }} <span class="text-xs font-normal text-ink-muted">data</span></p>
    </div>
</div>

{{-- Pratinjau Tabel --}}
<div class="dp-card p-5 sm:p-6">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-base font-semibold text-ink">Pratinjau Transaksi ({{ format_tanggal_id($dateFrom) }} – {{ format_tanggal_id($dateTo) }})</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-left text-xs">
            <thead>
                <tr class="border-b border-line text-ink-muted">
                    <th class="pb-3 font-medium">Tanggal</th>
                    <th class="pb-3 font-medium">Judul</th>
                    <th class="pb-3 font-medium">Kategori</th>
                    <th class="pb-3 font-medium">Dompet</th>
                    <th class="pb-3 font-medium">Jenis</th>
                    <th class="pb-3 text-right font-medium">Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($transactions as $tx)
                    <tr class="transition hover:bg-tile/40">
                        <td class="whitespace-nowrap py-3 text-ink-secondary">{{ format_tanggal_id($tx->transaction_date) }}</td>
                        <td class="py-3 font-medium text-ink">{{ $tx->title }}</td>
                        <td class="py-3 text-ink-secondary">{{ $tx->category?->name ?? '-' }}</td>
                        <td class="py-3 text-ink-secondary">{{ $tx->wallet?->name ?? '-' }}</td>
                        <td class="py-3">
                            <span class="dp-badge border text-[10px] {{ $tx->type === 'income' ? 'border-income/25 bg-income-soft text-income' : 'border-expense/25 bg-expense-soft text-expense' }}">
                                {{ $tx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap py-3 text-right font-semibold {{ $tx->type === 'income' ? 'text-income' : 'text-expense' }}">
                            {{ rupiah($tx->amount) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-ink-muted">Tidak ada transaksi pada periode filter yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $transactions->links('components.pagination') }}</div>
</div>
@endsection
