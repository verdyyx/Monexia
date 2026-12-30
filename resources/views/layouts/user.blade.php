@extends('layouts.base')

@section('title')
    @yield('page_title', 'Dashboard') — Monexia
@endsection

@section('body')
@php
    $navItems = [
        [
            'label' => 'Dashboard',
            'short_label' => 'Home',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
            'badge' => 0,
            'icon' => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        ],
        [
            'label' => 'Dompet & Transfer',
            'short_label' => 'Dompet',
            'route' => 'wallets.index',
            'active' => request()->routeIs('wallets.*'),
            'badge' => 0,
            'icon' => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
        ],
        [
            'label' => 'Transaksi',
            'short_label' => 'Transaksi',
            'route' => 'transactions.index',
            'active' => request()->routeIs('transactions.*'),
            'badge' => 0,
            'icon' => '<path d="M7 10h14l-4-4"/><path d="M17 14H3l4 4"/>',
        ],
        [
            'label' => 'Kategori',
            'short_label' => 'Kategori',
            'route' => 'categories.index',
            'active' => request()->routeIs('categories.*'),
            'badge' => 0,
            'icon' => '<path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
        ],
        [
            'label' => 'Target Tabungan',
            'short_label' => 'Tabungan',
            'route' => 'savings.index',
            'active' => request()->routeIs('savings.*'),
            'badge' => 0,
            'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        ],
        [
            'label' => 'Hutang & Piutang',
            'short_label' => 'Hutang',
            'route' => 'debts.index',
            'active' => request()->routeIs('debts.*'),
            'badge' => 0,
            'icon' => '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>',
        ],
        [
            'label' => 'Anggaran Bulanan',
            'short_label' => 'Anggaran',
            'route' => 'budgets.index',
            'active' => request()->routeIs('budgets.*'),
            'badge' => 0,
            'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        ],
        [
            'label' => 'Analisis Grafik',
            'short_label' => 'Analisis',
            'route' => 'analysis.index',
            'active' => request()->routeIs('analysis.*'),
            'badge' => 0,
            'icon' => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
        ],
        [
            'label' => 'Laporan PDF & Excel',
            'short_label' => 'Laporan',
            'route' => 'reports.index',
            'active' => request()->routeIs('reports.*'),
            'badge' => 0,
            'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        ],
        [
            'label' => 'Profil',
            'short_label' => 'Profil',
            'route' => 'profile',
            'active' => request()->routeIs('profile*'),
            'badge' => 0,
            'icon' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        ],
    ];

    $mobilePrimary = collect($navItems)->whereIn('route', ['dashboard', 'wallets.index', 'transactions.index', 'savings.index'])->values()->all();
    $mobileMore = collect($navItems)->whereIn('route', ['categories.index', 'debts.index', 'budgets.index', 'analysis.index', 'reports.index', 'profile'])->values()->all();
@endphp

<div class="flex min-h-screen bg-canvas">
    {{-- Sidebar Ikon Ramping (Desktop, Scrollable) --}}
    <aside class="sticky top-0 z-30 hidden h-screen w-[76px] shrink-0 flex-col items-center overflow-hidden border-r border-line bg-sidebar py-4 lg:flex">
        <div class="shrink-0 flex flex-col items-center gap-4 pb-3">
            <a href="{{ route('dashboard') }}" data-sidebar-tooltip="Monexia" class="focus:outline-none">
                <x-logo size="md" :showText="false" />
            </a>
            <div class="h-px w-8 bg-line"></div>
        </div>

        <nav class="no-scrollbar flex min-h-0 w-full flex-1 flex-col items-center gap-2 overflow-y-auto overscroll-contain py-1" aria-label="Menu Utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    data-sidebar-tooltip="{{ $item['label'] }}"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full transition duration-200 {{ $item['active'] ? 'bg-lavender text-canvas shadow-lavender' : 'text-ink-muted hover:bg-tile hover:text-ink' }}"
                    aria-label="{{ $item['label'] }}"
                >
                    <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        {!! $item['icon'] !!}
                    </svg>
                </a>
            @endforeach
        </nav>

        <div class="mt-2 flex shrink-0 flex-col items-center gap-2 border-t border-line/70 pt-3">
            <a
                href="{{ route('landing') }}"
                data-sidebar-tooltip="Halaman Utama"
                class="flex h-10 w-10 items-center justify-center rounded-full text-ink-muted transition hover:bg-tile hover:text-ink"
                aria-label="Halaman Utama"
            >
                <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M2 12h20"/>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                </svg>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    data-sidebar-tooltip="Keluar"
                    class="flex h-10 w-10 items-center justify-center rounded-full text-ink-muted transition hover:bg-expense-soft hover:text-expense"
                    aria-label="Keluar"
                >
                    <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Area Konten Utama --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-2.5 border-b border-line bg-canvas/90 px-3.5 backdrop-blur-xl sm:h-[72px] sm:gap-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-2">
                <a href="{{ route('dashboard') }}" class="shrink-0 lg:hidden focus:outline-none">
                    <x-logo size="sm" :showText="false" />
                </a>
                <span class="hidden text-sm font-medium text-ink sm:inline">Akun Pribadi</span>
                <span class="truncate text-sm font-semibold text-ink sm:hidden">Monex<span class="text-lavender">ia</span></span>
            </div>

            {{-- Kolom Pencarian Pill --}}
            <form method="GET" action="{{ route('transactions.index') }}" class="hidden max-w-md flex-1 md:block">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="search"
                        name="q"
                        value="{{ request()->routeIs('transactions.index') ? request('q') : '' }}"
                        placeholder="Cari transaksi atau catatan..."
                        class="w-full rounded-full border border-line bg-card py-2 pl-10 pr-4 text-xs text-ink placeholder-ink-muted transition focus:border-lavender focus:outline-none focus:ring-2 focus:ring-lavender/20"
                    >
                </div>
            </form>

            {{-- Profil Dropdown --}}
            <div class="relative flex shrink-0 items-center gap-2 sm:gap-3">
                <a href="{{ route('transactions.create') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-card text-lavender transition hover:border-lavender/50 hover:bg-lavender-soft md:hidden" title="Tambah Transaksi" aria-label="Tambah Transaksi">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </a>

                <button
                    type="button"
                    data-dropdown-toggle="user-profile-menu"
                    class="flex items-center gap-2 rounded-full border border-line bg-card py-1 pl-1 pr-2 transition hover:border-lavender/40 sm:gap-2.5 sm:pr-3"
                >
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-lavender-soft text-xs font-semibold text-lavender-light">
                        {{ auth()->user()->initials() }}
                    </span>
                    <span class="hidden text-left sm:block">
                        <span class="block max-w-[130px] truncate text-xs font-medium leading-tight text-ink">{{ auth()->user()->name }}</span>
                        <span class="block text-[10px] text-ink-muted">Pengguna Aktif</span>
                    </span>
                    <svg class="h-3.5 w-3.5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div id="user-profile-menu" data-dropdown-menu class="absolute right-0 top-12 hidden w-56 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-line bg-card p-1.5 shadow-2xl shadow-black/50">
                    <div class="border-b border-line px-3 py-2">
                        <p class="truncate text-xs font-medium text-ink">{{ auth()->user()->name }}</p>
                        <p class="truncate text-[11px] text-ink-muted">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile') }}" class="mt-1 flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs text-ink-secondary transition hover:bg-tile hover:text-ink">
                        Profil &amp; Ganti Password
                    </a>
                    <a href="{{ route('wallets.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs text-ink-secondary transition hover:bg-tile hover:text-ink">
                        Kelola Dompet
                    </a>
                    <a href="{{ route('landing') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs text-ink-secondary transition hover:bg-tile hover:text-ink">
                        Halaman Utama
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line pt-1">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs text-expense transition hover:bg-expense-soft">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="mx-auto w-full max-w-[1400px] flex-1 px-3.5 pb-32 pt-4 sm:px-6 sm:pt-6 lg:px-8 lg:py-7">
            <x-alerts />
            @yield('content')
        </main>
    </div>
</div>

{{-- Floating Liquid Glass Glossy Bottom Navigation Bar (Mobile Only) --}}
<x-mobile-glass-nav :items="$mobilePrimary" :moreItems="$mobileMore" />
@endsection
