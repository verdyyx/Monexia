@extends('layouts.base')

@section('title', 'Masuk — Monexia')

@section('body')
<div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12">
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="glow-lavender absolute left-1/2 top-0 h-[440px] w-[440px] -translate-x-1/2 rounded-full"></div>
    </div>

    <a href="{{ route('landing') }}" class="mb-8 focus:outline-none">
        <x-logo size="lg" />
    </a>

    <div class="dp-card w-full max-w-md p-7 shadow-2xl shadow-black/40 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-ink">Selamat Datang Kembali</h1>
            <p class="mt-1.5 text-sm text-ink-secondary">
                Masuk dengan email dan password Anda. Sistem akan mengarahkan otomatis sesuai peran akun.
            </p>
        </div>

        <x-alerts />

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="dp-label">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="dp-input"
                >
            </div>

            <div>
                <label for="password" class="dp-label">Password</label>
                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password Anda"
                        class="dp-input pr-11"
                    >
                    <button
                        type="button"
                        data-toggle-password="password"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-ink-muted hover:text-ink"
                        aria-label="Tampilkan atau sembunyikan password"
                    >
                        <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                            <line x1="2" y1="2" x2="22" y2="22"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-ink-secondary">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line bg-tile text-lavender focus:ring-lavender/30">
                    Ingat saya
                </label>
                <a href="{{ route('landing') }}" class="text-xs text-ink-muted transition hover:text-lavender">
                    Kembali ke beranda
                </a>
            </div>

            <button type="submit" class="dp-btn-primary mt-2 w-full py-3">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-ink-secondary">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-lavender hover:text-lavender-light">
                Daftar sekarang
            </a>
        </p>
    </div>
</div>
@endsection
