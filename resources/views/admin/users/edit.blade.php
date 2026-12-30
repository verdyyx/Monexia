@extends('layouts.admin')

@section('page_title', 'Edit Pengguna')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('admin.users.show', $user) }}" class="mb-2 inline-flex items-center gap-1.5 text-xs text-ink-secondary hover:text-lavender">
        &larr; Kembali ke Detail Pengguna
    </a>
    <h1 class="text-2xl font-bold tracking-tight text-ink">Edit Data Pengguna</h1>
    <p class="mt-1 text-sm text-ink-secondary">Perbarui informasi dasar akun <span class="font-medium text-ink">{{ $user->name }}</span>.</p>

    <div class="dp-card mt-6 p-6 sm:p-7">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="dp-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="dp-input">
            </div>

            <div>
                <label for="email" class="dp-label">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="dp-input">
            </div>

            <div>
                <label for="phone" class="dp-label">No. HP / WhatsApp <span class="text-ink-muted">(opsional)</span></label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="dp-input">
            </div>

            <div class="flex flex-wrap justify-end gap-2.5 pt-3">
                <a href="{{ route('admin.users.show', $user) }}" class="dp-btn-secondary py-2.5 text-xs">Batal</a>
                <button type="submit" class="dp-btn-primary py-2.5 text-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
