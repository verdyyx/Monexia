@extends('layouts.user')

@section('page_title', 'Dompet & Pindah Dana')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Dompet &amp; Pindah Dana</h1>
        <p class="mt-1 text-sm text-ink-secondary">Total saldo seluruh akun: <span class="font-semibold text-ink">{{ rupiah($totalBalance) }}</span></p>
    </div>
    <div class="flex flex-wrap gap-2.5">
        <a href="#pindah-dana" class="dp-btn-secondary py-2 text-xs">Pindah Dana</a>
        <button type="button" data-modal-open="add-wallet-modal" class="dp-btn-primary py-2 text-xs">+ Tambah Dompet</button>
    </div>
</div>

{{-- Grid Dompet --}}
<div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($wallets as $wallet)
        <div class="dp-card flex flex-col justify-between p-5 transition hover:border-line-strong">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl" style="background-color: {{ $wallet->color_hex }}22; color: {{ $wallet->color_hex }};">
                            @if ($wallet->type === 'bank')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 20 7 4 7"/></svg>
                            @elseif ($wallet->type === 'ewallet')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                            @endif
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-ink">{{ $wallet->name }}</h2>
                            <p class="text-[11px] text-ink-muted">
                                {{ $wallet->typeLabel() }}
                                @if ($wallet->provider_name) &middot; {{ $wallet->provider_name }} @endif
                                @if ($wallet->account_last4) (••{{ $wallet->account_last4 }}) @endif
                            </p>
                        </div>
                    </div>
                    @if ($wallet->is_primary)
                        <span class="dp-badge border border-lavender/30 bg-lavender-soft text-[10px] text-lavender-light">Utama</span>
                    @endif
                </div>

                <p class="mt-5 text-2xl font-bold text-ink" data-balance-value data-balance-real="{{ rupiah($wallet->current_balance) }}" data-balance-mask="Rp ••••••••">
                    {{ rupiah($wallet->current_balance) }}
                </p>
                <p class="mt-0.5 text-[11px] text-ink-muted">Saldo awal: {{ rupiah($wallet->initial_balance) }} &middot; {{ $wallet->transactions_count }} transaksi</p>
            </div>

            <div class="mt-5 flex items-center justify-end gap-2 border-t border-line pt-3.5">
                <button type="button" data-modal-open="edit-wallet-{{ $wallet->id }}" class="rounded-lg border border-line bg-tile px-3 py-1.5 text-[11px] font-medium text-lavender-light transition hover:border-lavender/50">
                    Edit
                </button>
                <button type="button" data-modal-open="delete-wallet-{{ $wallet->id }}" class="rounded-lg border border-expense/30 bg-expense-soft px-3 py-1.5 text-[11px] font-medium text-expense transition hover:bg-expense hover:text-white">
                    Hapus
                </button>
            </div>
        </div>

        {{-- Modal Edit Dompet --}}
        <div id="edit-wallet-{{ $wallet->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
            <div class="dp-card w-full max-w-md p-6">
                <h3 class="text-base font-semibold text-ink">Edit Dompet</h3>
                <form method="POST" action="{{ route('wallets.update', $wallet) }}" class="mt-4 space-y-3.5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="dp-label">Nama Dompet</label>
                        <input type="text" name="name" value="{{ $wallet->name }}" required class="dp-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="dp-label">Jenis</label>
                            <select name="type" required class="dp-input">
                                <option value="cash" @selected($wallet->type === 'cash')>Tunai</option>
                                <option value="bank" @selected($wallet->type === 'bank')>Bank</option>
                                <option value="ewallet" @selected($wallet->type === 'ewallet')>E-Wallet</option>
                            </select>
                        </div>
                        <div>
                            <label class="dp-label">Warna Aksen</label>
                            <input type="color" name="color_hex" value="{{ $wallet->color_hex }}" class="h-[42px] w-full cursor-pointer rounded-xl border border-line bg-tile p-1">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="dp-label">Penyedia <span class="text-ink-muted">(opsional)</span></label>
                            <input type="text" name="provider_name" value="{{ $wallet->provider_name }}" placeholder="BCA / GoPay" class="dp-input">
                        </div>
                        <div>
                            <label class="dp-label">4 Digit Akhir</label>
                            <input type="text" name="account_last4" value="{{ $wallet->account_last4 }}" maxlength="10" placeholder="4821" class="dp-input">
                        </div>
                    </div>
                    <div>
                        <label class="dp-label">Saldo Awal (Rp)</label>
                        <input type="number" name="initial_balance" value="{{ (float) $wallet->initial_balance }}" step="0.01" min="0" required class="dp-input">
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-ink-secondary">
                        <input type="checkbox" name="is_primary" value="1" @checked($wallet->is_primary) class="h-4 w-4 rounded border-line bg-tile text-lavender">
                        Jadikan dompet utama
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                        <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Hapus Dompet --}}
        <div id="delete-wallet-{{ $wallet->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
            <div class="dp-card w-full max-w-md p-6">
                <h3 class="text-base font-semibold text-ink">Hapus Dompet</h3>
                <p class="mt-2 text-xs text-ink-secondary">Yakin ingin menghapus dompet <span class="font-semibold text-ink">{{ $wallet->name }}</span>? Dompet yang masih memiliki riwayat transaksi atau transfer tidak dapat dihapus.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                    <form method="POST" action="{{ route('wallets.destroy', $wallet) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center rounded-full bg-expense px-5 py-2 text-xs font-semibold text-white hover:opacity-90">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="dp-card col-span-full p-10 text-center">
            <p class="text-sm font-medium text-ink">Belum ada dompet</p>
            <p class="mt-1 text-xs text-ink-muted">Tambahkan dompet tunai, rekening bank, atau e-wallet pertama Anda.</p>
            <button type="button" data-modal-open="add-wallet-modal" class="dp-btn-primary mt-4 py-2 text-xs">+ Tambah Dompet</button>
        </div>
    @endforelse
</div>

{{-- Pindah Dana Antar Dompet + Riwayat Transfer --}}
<div id="pindah-dana" class="grid gap-6 lg:grid-cols-12">
    <div class="dp-card p-6 lg:col-span-5">
        <h2 class="text-base font-semibold text-ink">Pindah Dana Antar Dompet</h2>
        <p class="mt-0.5 text-xs text-ink-secondary">Misalnya tarik tunai dari Bank ke Tunai atau top up E-Wallet.</p>

        @if ($wallets->count() < 2)
            <div class="mt-4 rounded-xl border border-warning/30 bg-warning-soft p-4 text-xs text-warning">
                Minimal diperlukan <strong>2 dompet</strong> untuk melakukan pindah dana.
            </div>
        @else
            <form method="POST" action="{{ route('wallets.transfer') }}" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="dp-label">Dari Dompet</label>
                    <select name="from_wallet_id" required class="dp-input">
                        @foreach ($wallets as $w)
                            <option value="{{ $w->id }}" @selected(old('from_wallet_id') == $w->id)>{{ $w->name }} ({{ rupiah($w->current_balance) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="dp-label">Ke Dompet</label>
                    <select name="to_wallet_id" required class="dp-input">
                        @foreach ($wallets as $idx => $w)
                            <option value="{{ $w->id }}" @selected(old('to_wallet_id', $idx === 1 ? $w->id : null) == $w->id)>{{ $w->name }} ({{ rupiah($w->current_balance) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="dp-label">Nominal (Rp)</label>
                        <input type="number" name="amount" value="{{ old('amount') }}" step="1" min="1" required placeholder="500000" class="dp-input">
                    </div>
                    <div>
                        <label class="dp-label">Biaya Admin (Rp)</label>
                        <input type="number" name="admin_fee" value="{{ old('admin_fee', 0) }}" step="1" min="0" class="dp-input">
                    </div>
                </div>
                <div>
                    <label class="dp-label">Tanggal Transfer</label>
                    <input type="date" name="transfer_date" value="{{ old('transfer_date', now()->toDateString()) }}" required class="dp-input">
                </div>
                <div>
                    <label class="dp-label">Catatan <span class="text-ink-muted">(opsional)</span></label>
                    <input type="text" name="notes" value="{{ old('notes') }}" maxlength="255" placeholder="Top up e-wallet bulanan" class="dp-input">
                </div>
                <button type="submit" class="dp-btn-primary w-full py-2.5 text-xs">Kirim Pindah Dana</button>
            </form>
        @endif
    </div>

    <div class="dp-card p-6 lg:col-span-7">
        <h2 class="text-base font-semibold text-ink">Riwayat Pindah Dana</h2>
        <p class="mt-0.5 text-xs text-ink-secondary">Membatalkan transfer akan otomatis mengembalikan saldo kedua dompet.</p>

        @if ($transfers->isEmpty())
            <p class="py-12 text-center text-xs text-ink-muted">Belum ada riwayat pindah dana.</p>
        @else
            <div class="mt-4 space-y-2.5">
                @foreach ($transfers as $tr)
                    <div class="dp-tile flex flex-col justify-between gap-3 p-3.5 sm:flex-row sm:items-center">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-ink">
                                {{ $tr->fromWallet?->name ?? 'Dompet' }}
                                <span class="mx-1 text-lavender">&rarr;</span>
                                {{ $tr->toWallet?->name ?? 'Dompet' }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-ink-muted">
                                {{ format_tanggal_id($tr->transfer_date) }}
                                @if ((float) $tr->admin_fee > 0) &middot; Biaya admin {{ rupiah($tr->admin_fee) }} @endif
                                @if ($tr->notes) &middot; {{ $tr->notes }} @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="text-xs font-bold text-lavender-light">{{ rupiah($tr->amount) }}</span>
                            <form method="POST" action="{{ route('wallets.transfers.destroy', $tr) }}" onsubmit="return confirm('Batalkan transfer ini dan kembalikan saldo kedua dompet?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-expense/30 bg-expense-soft px-2.5 py-1 text-[10px] font-medium text-expense transition hover:bg-expense hover:text-white">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $transfers->links('components.pagination') }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Tambah Dompet --}}
<div id="add-wallet-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
    <div class="dp-card w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-ink">Tambah Dompet Baru</h3>
        <form method="POST" action="{{ route('wallets.store') }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="dp-label">Nama Dompet</label>
                <input type="text" name="name" required placeholder="Contoh: Bank Mandiri / OVO" class="dp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Jenis</label>
                    <select name="type" required class="dp-input">
                        <option value="cash">Tunai</option>
                        <option value="bank">Bank</option>
                        <option value="ewallet">E-Wallet</option>
                    </select>
                </div>
                <div>
                    <label class="dp-label">Warna Aksen</label>
                    <input type="color" name="color_hex" value="#A99BE8" class="h-[42px] w-full cursor-pointer rounded-xl border border-line bg-tile p-1">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Penyedia <span class="text-ink-muted">(opsional)</span></label>
                    <input type="text" name="provider_name" placeholder="Mandiri / OVO" class="dp-input">
                </div>
                <div>
                    <label class="dp-label">4 Digit Akhir</label>
                    <input type="text" name="account_last4" maxlength="10" placeholder="1234" class="dp-input">
                </div>
            </div>
            <div>
                <label class="dp-label">Saldo Awal (Rp)</label>
                <input type="number" name="initial_balance" value="0" step="1" min="0" required class="dp-input">
            </div>
            <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-ink-secondary">
                <input type="checkbox" name="is_primary" value="1" class="h-4 w-4 rounded border-line bg-tile text-lavender">
                Jadikan dompet utama
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan Dompet</button>
            </div>
        </form>
    </div>
</div>
@endsection
