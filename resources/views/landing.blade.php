@extends('layouts.base')

@section('title', 'Monexia — Sistem Informasi Manajemen Keuangan Pribadi')

@section('body')
<div class="relative overflow-x-clip" data-landing-lazy>
    {{-- Latar Glow Halus --}}
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="glow-lavender absolute -top-32 left-1/4 h-[460px] w-[460px] rounded-full"></div>
        <div class="glow-lavender absolute bottom-0 right-0 h-[420px] w-[420px] rounded-full opacity-70"></div>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-line/80 bg-canvas/85 backdrop-blur-xl">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="focus:outline-none">
                <x-logo />
            </a>

            <nav class="hidden items-center gap-8 text-sm text-ink-secondary md:flex">
                <a href="#fitur" class="transition hover:text-ink">Fitur</a>
                <a href="#cara-kerja" class="transition hover:text-ink">Cara Kerja</a>
                <a href="#keamanan" class="transition hover:text-ink">Keamanan</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="dp-btn-primary">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="dp-btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="dp-btn-primary">Daftar Sekarang</a>
                @endauth
            </div>

            <button type="button" data-mobile-menu-toggle class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-tile text-ink md:hidden" aria-label="Buka menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="7" x2="20" y2="7"/>
                    <line x1="4" y1="12" x2="20" y2="12"/>
                    <line x1="4" y1="17" x2="20" y2="17"/>
                </svg>
            </button>
        </div>

        {{-- Menu Mobile --}}
        <div id="mobile-landing-menu" class="hidden border-t border-line bg-sidebar px-4 py-4 md:hidden">
            <div class="flex flex-col gap-3 text-sm">
                <a href="#fitur" class="rounded-xl px-3 py-2 text-ink-secondary hover:bg-tile hover:text-ink">Fitur</a>
                <a href="#cara-kerja" class="rounded-xl px-3 py-2 text-ink-secondary hover:bg-tile hover:text-ink">Cara Kerja</a>
                <a href="#keamanan" class="rounded-xl px-3 py-2 text-ink-secondary hover:bg-tile hover:text-ink">Keamanan</a>
                <div class="mt-2 flex flex-col gap-2 border-t border-line pt-3">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="dp-btn-primary w-full">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="dp-btn-secondary w-full">Masuk</a>
                        <a href="{{ route('register') }}" class="dp-btn-primary w-full">Daftar Sekarang</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
            <x-alerts />
        </div>

        {{-- Hero Section --}}
        <section class="bg-grid-pattern mx-auto max-w-7xl px-4 pb-20 pt-10 sm:px-6 lg:px-8 lg:pb-28 lg:pt-16">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <span class="dp-stagger-item dp-badge mb-5 border border-lavender/30 bg-lavender-soft text-lavender-light" style="--stagger-i: 0;">
                        <span class="h-1.5 w-1.5 rounded-full bg-lavender"></span>
                        Manajemen Keuangan Pribadi
                    </span>
                    <h1 class="dp-stagger-item text-3xl font-bold leading-tight tracking-tight text-ink sm:text-5xl lg:text-[52px]" style="--stagger-i: 1;">
                        Kelola Uang Lebih <span class="text-lavender">Disiplin</span>, Tenang, dan Terukur
                    </h1>
                    <p class="dp-stagger-item mt-5 max-w-xl text-base leading-relaxed text-ink-secondary" style="--stagger-i: 2;">
                        Catat pemasukan, pengeluaran, pindah dana antar dompet, target tabungan, hutang/piutang, hingga anggaran bulanan dalam satu dashboard gelap yang nyaman di mata.
                    </p>

                    <div class="dp-stagger-item mt-8 flex flex-wrap items-center gap-3.5" style="--stagger-i: 3;">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="dp-btn-primary px-7 py-3">
                                Ke Dashboard Saya
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="dp-btn-primary px-7 py-3">
                                Daftar Akun Gratis
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('login') }}" class="dp-btn-secondary px-7 py-3">
                                Masuk ke Akun
                            </a>
                        @endauth
                    </div>

                    <div class="dp-stagger-item mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs text-ink-secondary" style="--stagger-i: 4;">
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-income-soft text-income">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            Format Rupiah (Rp 1.000.000)
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-income-soft text-income">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            Privasi Data Terisolasi
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-income-soft text-income">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            Laporan PDF &amp; Excel
                        </span>
                    </div>
                </div>

                {{-- Pratinjau Visual Dashboard (Ilustrasi Statis) --}}
                <div class="dp-stagger-item lg:col-span-6" style="--stagger-i: 5;">
                    <div class="dp-card relative overflow-hidden p-4 shadow-2xl shadow-black/50 sm:p-6">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium uppercase tracking-wider text-ink-muted">Pratinjau Antarmuka</p>
                                <p class="mt-1 text-xl font-bold tracking-tight text-ink tabular-nums sm:text-3xl">Rp 12.849.000</p>
                                <p class="mt-0.5 text-xs text-ink-secondary">
                                    Transaksi terakhir: <span class="font-medium text-income">+Rp 2.250.000</span>
                                </p>
                            </div>
                            <span class="dp-badge shrink-0 border border-income/25 bg-income-soft text-income">+8% bln ini</span>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            {{-- Mini Dompet --}}
                            <div class="dp-tile p-3.5">
                                <p class="mb-2.5 text-xs font-medium text-ink-secondary">Dompet Aktif</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="min-w-0 rounded-xl border border-line bg-card p-2.5">
                                        <p class="text-[10px] text-ink-muted">Bank BCA</p>
                                        <p class="mt-1 truncate text-[11px] font-semibold text-ink sm:text-xs">Rp 9.949.000</p>
                                    </div>
                                    <div class="min-w-0 rounded-xl border border-line bg-card p-2.5">
                                        <p class="text-[10px] text-ink-muted">GoPay</p>
                                        <p class="mt-1 truncate text-[11px] font-semibold text-ink sm:text-xs">Rp 1.900.000</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Mini Grafik --}}
                            <div class="dp-tile p-3.5">
                                <div class="mb-1 flex items-center justify-between">
                                    <p class="text-xs font-medium text-ink-secondary">Arus Kas</p>
                                    <span class="text-[10px] text-lavender">30 hari</span>
                                </div>
                                <svg viewBox="0 0 220 62" class="h-14 w-full" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="previewGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#A99BE8" stop-opacity="0.38"/>
                                            <stop offset="100%" stop-color="#A99BE8" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M0,48 L22,42 L44,46 L68,30 L92,35 L118,18 L142,27 L166,12 L192,20 L220,8 L220,62 L0,62 Z" fill="url(#previewGrad)"/>
                                    <path d="M0,48 L22,42 L44,46 L68,30 L92,35 L118,18 L142,27 L166,12 L192,20 L220,8" fill="none" stroke="#A99BE8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="166" cy="12" r="3.5" fill="#F4F3F8" stroke="#A99BE8" stroke-width="2"/>
                                </svg>
                            </div>
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            {{-- Mini Kartu Virtual --}}
                            <div class="wallet-gradient-card flex flex-col justify-between rounded-2xl p-4 text-white">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-medium text-white/80">Dompet Utama</span>
                                    <span class="text-xs font-semibold">BCA</span>
                                </div>
                                <div class="mt-6">
                                    <p class="font-mono text-xs tracking-widest text-white/80">•••• •••• •••• 4821</p>
                                    <p class="mt-1 text-xs font-medium text-white">Budi Santoso</p>
                                </div>
                            </div>

                            {{-- Mini Transaksi Terbaru --}}
                            <div class="dp-tile p-3.5">
                                <p class="mb-2.5 text-xs font-medium text-ink-secondary">Transaksi Terbaru</p>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="truncate text-ink">Gaji Bulanan</span>
                                        <span class="font-medium text-income">+Rp 8.800.000</span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="truncate text-ink">Tagihan Listrik</span>
                                        <span class="font-medium text-expense">-Rp 920.000</span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="truncate text-ink">Makan Keluarga</span>
                                        <span class="font-medium text-expense">-Rp 450.000</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="mt-3 text-right text-[10px] text-ink-muted">* Data pada pratinjau bersifat ilustrasi</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur Unggulan (Lazy Reveal on Scroll + Stagger 40ms) --}}
        <section id="fitur" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-lazy-reveal>
                <span class="dp-badge mb-3 border border-line bg-tile text-lavender-light">Fitur Lengkap</span>
                <h2 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">Semua Kebutuhan Finansial di Satu Tempat</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-secondary">
                    Dirancang khusus agar kebiasaan mencatat keuangan harian menjadi cepat, rapi, dan mudah dianalisis.
                </p>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-lazy-stagger>
                @php
                    $features = [
                        [
                            'title' => 'Multi Dompet & Pindah Dana',
                            'desc' => 'Kelola saldo Tunai, Bank, dan E-Wallet secara terpisah serta lakukan transfer antar dompet dengan saldo otomatis sinkron.',
                            'icon' => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
                        ],
                        [
                            'title' => 'Transaksi & Kategori Fleksibel',
                            'desc' => 'Tambah, ubah, hapus, cari, dan filter transaksi berdasarkan tanggal, jenis, atau kategori bawaan maupun buatan sendiri.',
                            'icon' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
                        ],
                        [
                            'title' => 'Target Tabungan Visual',
                            'desc' => 'Tetapkan tujuan tabungan beserta nominal dan tenggat waktu lengkap dengan progress bar serta riwayat setoran.',
                            'icon' => '<path d="M19 5c-1.5 0-2.8 1.4-3 2-3.5-1.5-11-.3-11 5 0 1.8 0 3 2 4.5V20h4v-2h3v2h4v-4c1-.5 1.7-1 2-2h2v-4h-2c0-1-.5-1.5-1-2V5Z"/>',
                        ],
                        [
                            'title' => 'Hutang & Piutang Terpantau',
                            'desc' => 'Catat jatuh tempo, riwayat cicilan, dan status lunas otomatis untuk setiap kewajiban hutang maupun piutang Anda.',
                            'icon' => '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>',
                        ],
                        [
                            'title' => 'Anggaran & Peringatan Dini',
                            'desc' => 'Atur batas pengeluaran bulanan per kategori dan dapatkan peringatan otomatis saat hampir atau melewati batas.',
                            'icon' => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
                        ],
                        [
                            'title' => 'Analisis Grafik & Laporan',
                            'desc' => 'Pantau tren bulanan, komposisi pengeluaran, insight berbasis aturan, serta unduh laporan dalam format PDF dan Excel.',
                            'icon' => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
                        ],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <div data-lazy-reveal class="dp-card group p-6 hover:-translate-y-1 hover:border-lavender/45 hover:shadow-lg hover:shadow-lavender/5">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl border border-lavender/25 bg-lavender-soft text-lavender transition group-hover:bg-lavender group-hover:text-canvas">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $feature['icon'] !!}
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-ink">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-secondary">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Cara Kerja (Lazy Reveal on Scroll + Stagger 40ms) --}}
        <section id="cara-kerja" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="dp-card p-8 sm:p-12" data-lazy-reveal>
                <div class="mx-auto max-w-2xl text-center">
                    <span class="dp-badge mb-3 border border-line bg-tile text-lavender-light">Cara Kerja</span>
                    <h2 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">Tiga Langkah Mudah Memulai</h2>
                </div>

                <div class="mt-12 grid gap-8 md:grid-cols-3" data-lazy-stagger>
                    <div class="relative" data-lazy-reveal>
                        <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-lavender-soft text-lg font-bold text-lavender">01</div>
                        <h3 class="text-lg font-semibold text-ink">Daftar Akun</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-secondary">
                            Buat akun dengan nama, email, dan password Anda. Pendaftar baru berstatus <span class="text-warning">menunggu</span> konfirmasi.
                        </p>
                    </div>
                    <div class="relative" data-lazy-reveal>
                        <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-lavender-soft text-lg font-bold text-lavender">02</div>
                        <h3 class="text-lg font-semibold text-ink">Dikonfirmasi Admin</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-secondary">
                            Administrator memverifikasi dan menyetujui pendaftaran Anda untuk menjaga keamanan akses sistem.
                        </p>
                    </div>
                    <div class="relative" data-lazy-reveal>
                        <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-lavender-soft text-lg font-bold text-lavender">03</div>
                        <h3 class="text-lg font-semibold text-ink">Kelola Keuangan</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-secondary">
                            Masuk ke dashboard pribadi Anda, atur dompet, catat transaksi, pantau anggaran, dan analisis perkembangan dana.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Keamanan & Privasi (Lazy Reveal on Scroll + Stagger 40ms) --}}
        <section id="keamanan" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="dp-card grid items-center gap-8 p-8 sm:p-10 lg:grid-cols-12" data-lazy-reveal>
                <div class="lg:col-span-7">
                    <span class="dp-badge mb-3 border border-income/30 bg-income-soft text-income">Privasi &amp; Keamanan</span>
                    <h2 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Data Keuangan Anda Hanya Milik Anda</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-secondary">
                        Monexia memisahkan hak akses secara tegas antara administrator dan pengguna. Administrator hanya bertugas menyetujui pendaftaran dan mengelola akun—tidak pernah dapat membuka saldo, transaksi, tabungan, maupun laporan keuangan pengguna.
                    </p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 lg:col-span-5" data-lazy-stagger>
                    <div class="dp-tile p-4 hover:border-lavender/40" data-lazy-reveal>
                        <p class="text-sm font-semibold text-ink">Enkripsi Password</p>
                        <p class="mt-1 text-xs text-ink-secondary">Password di-hash aman dengan bcrypt Laravel.</p>
                    </div>
                    <div class="dp-tile p-4 hover:border-lavender/40" data-lazy-reveal>
                        <p class="text-sm font-semibold text-ink">Proteksi CSRF</p>
                        <p class="mt-1 text-xs text-ink-secondary">Semua formulir divalidasi dan dilindungi token CSRF.</p>
                    </div>
                    <div class="dp-tile p-4 hover:border-lavender/40" data-lazy-reveal>
                        <p class="text-sm font-semibold text-ink">Isolasi Role</p>
                        <p class="mt-1 text-xs text-ink-secondary">Middleware membatasi akses admin dari data keuangan.</p>
                    </div>
                    <div class="dp-tile p-4 hover:border-lavender/40" data-lazy-reveal>
                        <p class="text-sm font-semibold text-ink">Akses Pemilik</p>
                        <p class="mt-1 text-xs text-ink-secondary">Setiap user hanya melihat datanya sendiri.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA Akhir (Lazy Reveal on Scroll) --}}
        <section class="mx-auto max-w-7xl px-4 pb-24 pt-12 sm:px-6 lg:px-8">
            <div class="wallet-gradient-card relative overflow-hidden rounded-3xl px-6 py-12 text-center sm:px-12" data-lazy-reveal>
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Siap Lebih Disiplin Mengatur Keuangan?</h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-white/80">
                    Mulai catat arus kas harian Anda dengan antarmuka bersih, cepat, dan terstruktur bersama Monexia.
                </p>
                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('register') }}" class="btn-morph inline-flex items-center justify-center rounded-full bg-white px-7 py-3 text-sm font-semibold text-canvas hover:bg-lavender-light">
                        Buat Akun Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn-morph inline-flex items-center justify-center rounded-full border border-white/30 bg-white/10 px-7 py-3 text-sm font-medium text-white backdrop-blur hover:bg-white/20">
                        Masuk
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-line bg-sidebar" data-lazy-reveal>
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-ink-secondary sm:flex-row sm:px-6 lg:px-8">
            <x-logo size="sm" />
            <div class="flex flex-wrap items-center justify-center gap-6">
                <a href="#fitur" class="hover:text-ink">Fitur</a>
                <a href="#cara-kerja" class="hover:text-ink">Cara Kerja</a>
                <a href="#keamanan" class="hover:text-ink">Keamanan</a>
                <a href="{{ route('login') }}" class="hover:text-ink">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-ink">Daftar</a>
            </div>
            <p class="text-ink-muted">&copy; {{ date('Y') }} Monexia. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>
</div>
@endsection
