@extends('layouts.user')

@section('page_title', 'Kategori')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ink">Kategori Transaksi</h1>
        <p class="mt-1 text-sm text-ink-secondary">Gunakan kategori bawaan atau buat kategori pribadi sesuai kebutuhan Anda.</p>
    </div>
    <button type="button" data-modal-open="add-category-modal" class="dp-btn-primary py-2 text-xs">+ Kategori Baru</button>
</div>

{{-- Filter Jenis --}}
<div class="mb-5 inline-flex rounded-full border border-line bg-card p-1 text-xs font-medium">
    <a href="{{ route('categories.index', ['type' => 'all']) }}" class="rounded-full px-4 py-1.5 transition {{ $type === 'all' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">Semua</a>
    <a href="{{ route('categories.index', ['type' => 'income']) }}" class="rounded-full px-4 py-1.5 transition {{ $type === 'income' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">Pemasukan</a>
    <a href="{{ route('categories.index', ['type' => 'expense']) }}" class="rounded-full px-4 py-1.5 transition {{ $type === 'expense' ? 'bg-lavender text-canvas' : 'text-ink-secondary hover:text-ink' }}">Pengeluaran</a>
</div>

{{-- Kategori Buatan Sendiri --}}
<div class="dp-card mb-6 p-5 sm:p-6">
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-base font-semibold text-ink">Kategori Buatan Saya</h2>
            <p class="text-xs text-ink-muted">Hanya terlihat dan bisa dikelola oleh akun Anda.</p>
        </div>
        <span class="dp-badge border border-lavender/30 bg-lavender-soft text-lavender-light">{{ $customCategories->count() }} kategori</span>
    </div>

    @if ($customCategories->isEmpty())
        <div class="dp-tile py-8 text-center">
            <p class="text-xs text-ink-muted">Belum ada kategori buatan sendiri.</p>
            <button type="button" data-modal-open="add-category-modal" class="mt-2 text-xs font-medium text-lavender hover:underline">+ Tambah kategori pertama</button>
        </div>
    @else
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($customCategories as $cat)
                <div class="dp-tile flex items-center justify-between gap-3 p-3.5">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-bold" style="background-color: {{ $cat->color_hex }}22; color: {{ $cat->color_hex }};">
                            {{ strtoupper(substr($cat->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-ink">{{ $cat->name }}</p>
                            <span class="text-[10px] {{ $cat->type === 'income' ? 'text-income' : 'text-expense' }}">
                                {{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <button type="button" data-modal-open="edit-cat-{{ $cat->id }}" class="rounded-lg border border-line bg-card px-2.5 py-1 text-[10px] font-medium text-lavender-light hover:border-lavender/50">Edit</button>
                        <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-expense/30 bg-expense-soft px-2.5 py-1 text-[10px] font-medium text-expense hover:bg-expense hover:text-white">Hapus</button>
                        </form>
                    </div>
                </div>

                {{-- Modal Edit Kategori --}}
                <div id="edit-cat-{{ $cat->id }}" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                    <div class="dp-card w-full max-w-md p-6">
                        <h3 class="text-base font-semibold text-ink">Edit Kategori</h3>
                        <form method="POST" action="{{ route('categories.update', $cat) }}" class="mt-4 space-y-3.5">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="dp-label">Nama Kategori</label>
                                <input type="text" name="name" value="{{ $cat->name }}" required class="dp-input">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="dp-label">Jenis</label>
                                    <select name="type" required class="dp-input">
                                        <option value="income" @selected($cat->type === 'income')>Pemasukan</option>
                                        <option value="expense" @selected($cat->type === 'expense')>Pengeluaran</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="dp-label">Warna</label>
                                    <input type="color" name="color_hex" value="{{ $cat->color_hex }}" class="h-[42px] w-full cursor-pointer rounded-xl border border-line bg-tile p-1">
                                </div>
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
</div>

{{-- Kategori Bawaan Sistem --}}
<div class="dp-card p-5 sm:p-6">
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-base font-semibold text-ink">Kategori Bawaan</h2>
            <p class="text-xs text-ink-muted">Kategori standar yang disediakan otomatis oleh Monexia.</p>
        </div>
        <span class="dp-badge border border-line bg-tile text-ink-muted">{{ $defaultCategories->count() }} bawaan</span>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($defaultCategories as $cat)
            <div class="dp-tile flex items-center gap-3 p-3.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-bold" style="background-color: {{ $cat->color_hex }}22; color: {{ $cat->color_hex }};">
                    {{ strtoupper(substr($cat->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-medium text-ink">{{ $cat->name }}</p>
                    <p class="text-[10px] {{ $cat->type === 'income' ? 'text-income' : 'text-expense' }}">
                        {{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Modal Tambah Kategori --}}
<div id="add-category-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
    <div class="dp-card w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-ink">Tambah Kategori Baru</h3>
        <form method="POST" action="{{ route('categories.store') }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="dp-label">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Contoh: Kopi / Dividen Saham" class="dp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="dp-label">Jenis</label>
                    <select name="type" required class="dp-input">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
                <div>
                    <label class="dp-label">Warna</label>
                    <input type="color" name="color_hex" value="#A99BE8" class="h-[42px] w-full cursor-pointer rounded-xl border border-line bg-tile p-1">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="dp-btn-secondary py-2 text-xs">Batal</button>
                <button type="submit" class="dp-btn-primary py-2 text-xs">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
