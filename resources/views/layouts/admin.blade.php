@extends('layouts.base')

@section('title')
    @yield('page_title', 'Panel Admin') — Monexia
@endsection

@section('body')
@php
    $pendingBadge = \App\Models\User::where('role', 'user')->where('status', 'pending')->count();
    $navItems = [
        [
            'label' => 'Dashboard',
            'short_label' => 'Home',
            'route' => 'admin.dashboard',
            'active' => request()->routeIs('admin.dashboard'),
            'badge' => 0,
            'icon' => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        ],
        [
            'label' => 'Pendaftar Baru',
            'short_label' => 'Daftar',
            'route' => 'admin.registrations.index',
            'active' => request()->routeIs('admin.registrations.*'),
            'badge' => $pendingBadge,
            'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>',
        ],
        [
            'label' => 'Kelola User',
            'short_label' => 'User',
            'route' => 'admin.users.index',
            'active' => request()->routeIs('admin.users.*'),
            'badge' => 0,
            'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        ],
        [
            'label' => 'Log Aktivitas',
            'short_label' => 'Log',
            'route' => 'admin.logs.index',
            'active' => request()->routeIs('admin.logs.*'),
            'badge' => 0,
            'icon' => '<path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/>',
        ],
        [
            'label' => 'Profil Admin',
            'short_label' => 'Profil',
            'route' => 'admin.profile',
            'active' => request()->routeIs('admin.profile*'),
            'badge' => 0,
            'icon' => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',
        ],
    ];
@endphp

<div class="flex min-h-screen bg-canvas">
    {{-- Sidebar Ikon Ramping (Desktop, Scrollable) --}}
    <aside class="sticky top-0 z-30 hidden h-screen w-[76px] shrink-0 flex-col items-center overflow-hidden border-r border-line bg-sidebar py-4 lg:flex">
        <div class="shrink-0 flex flex-col items-center gap-4 pb-3">
            <a href="{{ route('admin.dashboard') }}" data-sidebar-tooltip="Monexia Admin" class="focus:outline-none">
                <x-logo size="md" :showText="false" />
            </a>
            <div class="h-px w-8 bg-line"></div>
        </div>

        <nav class="no-scrollbar flex min-h-0 w-full flex-1 flex-col items-center gap-2 overflow-y-auto overscroll-contain py-1" aria-label="Menu Admin">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    data-sidebar-tooltip="{{ $item['label'] }}"
                    class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full transition duration-200 {{ $item['active'] ? 'bg-lavender text-canvas shadow-lavender' : 'text-ink-muted hover:bg-tile hover:text-ink' }}"
                    aria-label="{{ $item['label'] }}"
                >
                    <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        {!! $item['icon'] !!}
                    </svg>
                    @if ($item['badge'] > 0)
                        <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-warning px-1 text-[10px] font-bold text-canvas">
                            {{ $item['badge'] }}
                        </span>
                    @endif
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

    {{-- Konten Utama --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-2.5 border-b border-line bg-canvas/90 px-3.5 backdrop-blur-xl sm:h-[72px] sm:gap-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 lg:hidden focus:outline-none">
                    <x-logo size="sm" :showText="false" />
                </a>
                <span class="dp-badge truncate border border-lavender/30 bg-lavender-soft text-[11px] text-lavender-light sm:text-xs">Panel Admin</span>
            </div>

            {{-- Pencarian Cepat User --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="hidden max-w-md flex-1 md:block">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="search"
                        name="q"
                        value="{{ request()->routeIs('admin.users.index') ? request('q') : '' }}"
                        placeholder="Cari nama, email, atau nomor HP user..."
                        class="w-full rounded-full border border-line bg-card py-2 pl-10 pr-4 text-xs text-ink placeholder-ink-muted transition focus:border-lavender focus:outline-none focus:ring-2 focus:ring-lavender/20"
                    >
                </div>
            </form>

            {{-- Kanan: Notifikasi Pending & Profil Admin --}}
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <a
                    href="{{ route('admin.registrations.index') }}"
                    class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-card text-ink-secondary transition hover:border-lavender/50 hover:text-ink sm:h-10 sm:w-10"
                    title="{{ $pendingBadge }} pendaftar menunggu"
                    aria-label="Pendaftar menunggu"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                    @if ($pendingBadge > 0)
                        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-warning ring-2 ring-card"></span>
                    @endif
                </a>

                <div class="relative">
                    <button
                        type="button"
                        data-dropdown-toggle="admin-profile-menu"
                        class="flex items-center gap-2 rounded-full border border-line bg-card py-1 pl-1 pr-2 transition hover:border-lavender/40 sm:gap-2.5 sm:pr-3"
                    >
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-lavender-soft text-xs font-semibold text-lavender-light">
                            {{ auth()->user()->initials() }}
                        </span>
                        <span class="hidden text-left sm:block">
                            <span class="block max-w-[130px] truncate text-xs font-medium leading-tight text-ink">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-ink-muted">Administrator</span>
                        </span>
                        <svg class="h-3.5 w-3.5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>

                    <div id="admin-profile-menu" data-dropdown-menu class="absolute right-0 mt-2 hidden w-52 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-line bg-card p-1.5 shadow-2xl shadow-black/50">
                        <div class="border-b border-line px-3 py-2">
                            <p class="truncate text-xs font-medium text-ink">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[11px] text-ink-muted">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('admin.profile') }}" class="mt-1 flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs text-ink-secondary transition hover:bg-tile hover:text-ink">
                            Profil &amp; Password
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs text-expense transition hover:bg-expense-soft">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="mx-auto w-full max-w-7xl flex-1 px-3.5 pb-32 pt-4 sm:px-6 sm:pt-6 lg:px-8 lg:py-8">
            <x-alerts />
            @yield('content')
        </main>
    </div>
</div>

{{-- Floating Liquid Glass Bottom Bar (Mobile Only) --}}
<x-mobile-glass-nav :items="$navItems" />
@endsection
