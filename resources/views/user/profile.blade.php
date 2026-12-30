@extends('layouts.user')

@section('page_title', 'Profil & Keamanan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-ink">Profil &amp; Ganti Password</h1>
    <p class="mt-1 text-sm text-ink-secondary">Kelola informasi pribadi dan keamanan akun Monexia Anda.</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="dp-card p-6">
        <h2 class="text-base font-semibold text-ink">Informasi Akun</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="dp-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="dp-input">
            </div>
            <div>
                <label for="email" class="dp-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="dp-input">
            </div>
            <div>
                <label for="phone" class="dp-label">No. HP / WhatsApp <span class="text-ink-muted">(opsional)</span></label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="dp-input">
            </div>
            <button type="submit" class="dp-btn-primary py-2.5 text-xs">Simpan Profil</button>
        </form>
    </div>

    <div class="dp-card p-6">
        <h2 class="text-base font-semibold text-ink">Ganti Password</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="dp-label">Password Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required class="dp-input">
            </div>
            <div>
                <label for="password" class="dp-label">Password Baru</label>
                <input id="password" type="password" name="password" required minlength="8" class="dp-input">
            </div>
            <div>
                <label for="password_confirmation" class="dp-label">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="dp-input">
            </div>
            <button type="submit" class="dp-btn-secondary py-2.5 text-xs">Perbarui Password</button>
        </form>
    </div>
</div>
@endsection
