@extends('layouts.user')

@section('page_title', $transaction ? 'Ubah Transaksi' : 'Tambah Transaksi')

@section('content')
@php
    $currentType = old('type', $transaction?->type ?? $defaultType);
    $currentCat = old('category_id', $transaction?->category_id);
@endphp

<div class="mx-auto max-w-2xl">
    <a href="{{ route('transactions.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-xs text-ink-secondary hover:text-lavender">
        &larr; Kembali ke Daftar Transaksi
    </a>
    <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $transaction ? 'Ubah Transaksi' : 'Tambah Transaksi Baru' }}</h1>
    <p class="mt-1 text-sm text-ink-secondary">Saldo dompet akan diperbarui otomatis sesuai jenis dan nominal transaksi.</p>

    @if ($wallets->isEmpty())
        <div class="dp-card mt-6 p-6 text-center">
            <p class="text-sm font-medium text-ink">Anda belum memiliki dompet</p>
            <p class="mt-1 text-xs text-ink-secondary">Buat minimal satu dompet terlebih dahulu sebelum mencatat transaksi.</p>
            <a href="{{ route('wallets.index') }}" class="dp-btn-primary mt-4 py-2 text-xs">Buka Halaman Dompet</a>
        </div>
    @else
        <div class="dp-card mt-6 p-6 sm:p-7">
            <form method="POST" action="{{ $transaction ? route('transactions.update', $transaction) : route('transactions.store') }}" class="space-y-4">
                @csrf
                @if ($transaction)
                    @method('PUT')
                @endif

                {{-- Pilih Jenis --}}
                <div>
                    <label class="dp-label">Jenis Transaksi</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="expense" class="peer sr-only" @checked($currentType === 'expense')>
                            <div class="flex items-center justify-center gap-2 rounded-xl border border-line bg-tile py-3 text-xs font-semibold text-ink-secondary transition peer-checked:border-expense peer-checked:bg-expense-soft peer-checked:text-expense">
                                Pengeluaran
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="income" class="peer sr-only" @checked($currentType === 'income')>
                            <div class="flex items-center justify-center gap-2 rounded-xl border border-line bg-tile py-3 text-xs font-semibold text-ink-secondary transition peer-checked:border-income peer-checked:bg-income-soft peer-checked:text-income">
                                Pemasukan
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="title" class="dp-label">Judul Transaksi</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $transaction?->title) }}" required maxlength="120" placeholder="Contoh: Makan Siang / Gaji Bulanan" class="dp-input">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="amount" class="dp-label">Nominal (Rp)</label>
                        <input id="amount" type="number" name="amount" value="{{ old('amount', $transaction ? (float) $transaction->amount : '') }}" step="1" min="1" required placeholder="50000" class="dp-input">
                    </div>
                    <div>
                        <label for="wallet_id" class="dp-label">Dompet</label>
                        <select id="wallet_id" name="wallet_id" required class="dp-input">
                            @foreach ($wallets as $w)
                                <option value="{{ $w->id }}" @selected(old('wallet_id', $transaction?->wallet_id) == $w->id)>
                                    {{ $w->name }} ({{ rupiah($w->current_balance) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-1">
                        <label for="category_id" class="dp-label">Kategori</label>
                        <select id="category_id" name="category_id" required class="dp-input">
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" data-cat-type="{{ $c->type }}" @selected($currentCat == $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="transaction_date" class="dp-label">Tanggal</label>
                        <input id="transaction_date" type="date" name="transaction_date" value="{{ old('transaction_date', $transaction?->transaction_date?->toDateString() ?? now()->toDateString()) }}" required class="dp-input">
                    </div>
                    <div>
                        <label for="transaction_time" class="dp-label">Jam <span class="text-ink-muted">(opsional)</span></label>
                        <input id="transaction_time" type="time" name="transaction_time" value="{{ old('transaction_time', $transaction?->transaction_time ? substr($transaction->transaction_time, 0, 5) : now()->format('H:i')) }}" class="dp-input">
                    </div>
                </div>

                <div>
                    <label for="notes" class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Tambahkan detail transaksi bila perlu..." class="dp-input">{{ old('notes', $transaction?->notes) }}</textarea>
                </div>

                <div class="flex flex-wrap justify-end gap-2.5 pt-2">
                    <a href="{{ route('transactions.index') }}" class="dp-btn-secondary py-2.5 text-xs">Batal</a>
                    <button type="submit" class="dp-btn-primary py-2.5 text-xs">
                        {{ $transaction ? 'Simpan Perubahan' : 'Simpan Transaksi' }}
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const catSelect = document.getElementById('category_id');
    if (!catSelect || !typeRadios.length) return;

    function syncCategories() {
        const selected = document.querySelector('input[name="type"]:checked')?.value || 'expense';
        let firstVisible = null;
        let currentVisible = false;

        Array.from(catSelect.options).forEach((opt) => {
            const match = opt.getAttribute('data-cat-type') === selected;
            opt.hidden = !match;
            opt.disabled = !match;
            if (match && !firstVisible) firstVisible = opt;
            if (match && opt.selected) currentVisible = true;
        });

        if (!currentVisible && firstVisible) {
            firstVisible.selected = true;
        }
    }

    typeRadios.forEach((r) => r.addEventListener('change', syncCategories));
    syncCategories();
});
</script>
@endpush
