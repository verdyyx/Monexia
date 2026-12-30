@extends('layouts.user')

@section('page_title', 'Transaksi')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Daftar Transaksi</h1>
        <p class="mt-1 text-sm text-ink-secondary">Catat, cari, filter, ubah, dan hapus pemasukan maupun pengeluaran Anda.</p>
    </div>
    <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto sm:flex-wrap">
        <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="dp-btn-secondary w-full py-2 text-xs text-income sm:w-auto">+ Pemasukan</a>
        <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="dp-btn-primary w-full py-2 text-xs sm:w-auto">+ Transaksi</a>
    </div>
</div>

{{-- Ringkasan Hasil Filter --}}
<div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Total Pemasukan (Filter)</p>
        <p class="mt-1 text-lg font-bold text-income" data-balance-value data-balance-real="{{ rupiah($summaryIncome) }}" data-balance-mask="Rp ••••••">{{ rupiah($summaryIncome) }}</p>
    </div>
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Total Pengeluaran (Filter)</p>
        <p class="mt-1 text-lg font-bold text-expense" data-balance-value data-balance-real="{{ rupiah($summaryExpense) }}" data-balance-mask="Rp ••••••">{{ rupiah($summaryExpense) }}</p>
    </div>
    <div class="dp-card p-4">
        <p class="text-[11px] text-ink-muted">Selisih Bersih</p>
        @php $diff = $summaryIncome - $summaryExpense; @endphp
        <p class="mt-1 text-lg font-bold {{ $diff >= 0 ? 'text-lavender-light' : 'text-expense' }}" data-balance-value data-balance-real="{{ rupiah($diff) }}" data-balance-mask="Rp ••••••">{{ rupiah($diff) }}</p>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('transactions.index') }}" class="dp-card mb-5 p-4">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label class="dp-label">Cari</label>
            <input type="search" name="q" value="{{ $search }}" placeholder="Judul atau catatan..." class="dp-input py-2 text-xs">
        </div>
        <div>
            <label class="dp-label">Jenis</label>
            <select name="type" class="dp-input py-2 text-xs">
                <option value="all" @selected($type === 'all')>Semua</option>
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
        <div class="grid grid-cols-1 gap-2 min-[400px]:grid-cols-2">
            <div>
                <label class="dp-label">Dari</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="dp-input px-2.5 py-2 text-xs">
            </div>
            <div>
                <label class="dp-label">Sampai</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="dp-input px-2.5 py-2 text-xs">
            </div>
        </div>
    </div>

    <div class="mt-3 flex flex-wrap justify-end gap-2 border-t border-line pt-3">
        <a href="{{ route('transactions.index') }}" class="dp-btn-ghost py-1.5 text-xs">Reset Filter</a>
        <button type="submit" class="dp-btn-secondary py-1.5 text-xs">Terapkan Filter</button>
    </div>
</form>

{{-- Tabel Transaksi --}}
<div class="dp-card p-5 sm:p-6">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-xs">
            <thead>
                <tr class="border-b border-line text-ink-muted">
                    <th class="pb-3 font-medium">Transaksi</th>
                    <th class="pb-3 font-medium">Kategori</th>
                    <th class="pb-3 font-medium">Dompet</th>
                    <th class="pb-3 font-medium">Tanggal</th>
                    <th class="pb-3 text-right font-medium">Nominal</th>
                    <th class="pb-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($transactions as $tx)
                    <tr class="transition hover:bg-tile/40">
                        <td class="py-3.5">
                            <p class="font-medium text-ink">{{ $tx->title }}</p>
                            @if ($tx->notes)
                                <p class="max-w-[240px] truncate text-[11px] text-ink-muted">{{ $tx->notes }}</p>
                            @endif
                        </td>
                        <td class="py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium" style="background-color: {{ $tx->category?->color_hex ?? '#A99BE8' }}22; color: {{ $tx->category?->color_hex ?? '#A99BE8' }};">
                                {{ $tx->category?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 text-ink-secondary">{{ $tx->wallet?->name ?? '-' }}</td>
                        <td class="whitespace-nowrap py-3.5 text-ink-secondary">
                            {{ format_tanggal_id($tx->transaction_date) }}
                            @if ($tx->transaction_time)
                                <span class="block text-[10px] text-ink-muted">{{ substr($tx->transaction_time, 0, 5) }} WIB</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap py-3.5 text-right font-semibold {{ $tx->type === 'income' ? 'text-income' : 'text-expense' }}" data-balance-value data-balance-real="{{ ($tx->type === 'income' ? '+' : '-') . rupiah($tx->amount) }}" data-balance-mask="••••">
                            {{ ($tx->type === 'income' ? '+' : '-') . rupiah($tx->amount) }}
                        </td>
                        <td class="whitespace-nowrap py-3.5 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('transactions.edit', $tx) }}" class="rounded-lg border border-line bg-tile px-2.5 py-1 text-[11px] font-medium text-lavender-light hover:border-lavender/50">Ubah</a>
                                <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi {{ $tx->title }}? Saldo dompet akan otomatis dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-expense/30 bg-expense-soft px-2.5 py-1 text-[11px] font-medium text-expense hover:bg-expense hover:text-white">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <p class="text-sm font-medium text-ink">Belum ada transaksi sesuai filter</p>
                            <a href="{{ route('transactions.create') }}" class="mt-2 inline-block text-xs font-medium text-lavender hover:underline">+ Catat transaksi baru</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transactions->links('components.pagination') }}
    </div>
</div>
@endsection
