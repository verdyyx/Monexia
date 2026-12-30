@props(['items' => [], 'moreItems' => []])

@php
    $hasMore = count($moreItems) > 0;
    $moreActive = $hasMore && collect($moreItems)->contains(fn ($i) => (bool) ($i['active'] ?? false));
@endphp

{{-- Liquid Glass Popover Sheet (opsional bila ada $moreItems) --}}
@if ($hasMore)
    <div id="glass-more-sheet" data-glass-sheet class="fixed inset-0 z-50 hidden lg:hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-[2px]" data-glass-sheet-close></div>
        <div class="pb-safe-dock pointer-events-none absolute inset-x-0 bottom-[78px] flex justify-center px-3">
            <div class="liquid-glass-dock pointer-events-auto max-h-[65dvh] w-full max-w-[360px] overflow-y-auto rounded-3xl p-2.5">
                <p class="px-3 pb-1.5 pt-1 text-[10px] font-semibold uppercase tracking-wider text-ink-muted">Menu Lainnya</p>
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ($moreItems as $m)
                        @php $mActive = (bool) ($m['active'] ?? false); @endphp
                        <a
                            href="{{ route($m['route']) }}"
                            class="relative z-10 flex min-w-0 items-center gap-2.5 rounded-2xl px-3 py-2.5 text-xs font-medium transition active:scale-95 {{ $mActive ? 'liquid-glass-pill-active text-white' : 'text-ink-secondary hover:bg-white/5 hover:text-ink' }}"
                        >
                            <svg class="h-4 w-4 shrink-0 {{ $mActive ? 'text-lavender-light' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $m['icon'] !!}
                            </svg>
                            <span class="truncate">{{ $m['short_label'] ?? $m['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Floating Liquid Glass Bottom Navigation Bar (Mobile Only, shared by Admin & User) --}}
<div class="pb-safe-dock pointer-events-none fixed inset-x-0 bottom-0 z-40 flex justify-center px-2.5 sm:px-4 lg:hidden">
    <nav
        class="liquid-glass-dock pointer-events-auto flex w-full max-w-[420px] items-center justify-between gap-0.5 rounded-full p-1 min-[380px]:gap-1 min-[380px]:p-1.5"
        aria-label="Navigasi bawah"
    >
        @foreach ($items as $item)
            @php
                $isActive = (bool) ($item['active'] ?? false);
                $badge = (int) ($item['badge'] ?? 0);
                $shortLabel = $item['short_label'] ?? $item['label'];
            @endphp
            <a
                href="{{ route($item['route']) }}"
                class="relative z-10 flex min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5 transition duration-200 active:scale-95 min-[380px]:px-1.5 min-[380px]:py-2 {{ $isActive ? 'liquid-glass-pill-active text-white' : 'text-ink-secondary hover:text-ink' }}"
                aria-label="{{ $item['label'] }}"
                @if($isActive) aria-current="page" @endif
            >
                <span class="relative flex items-center justify-center">
                    <svg class="h-[18px] w-[18px] transition-transform duration-200 min-[380px]:h-[19px] min-[380px]:w-[19px] {{ $isActive ? 'scale-105 text-lavender-light drop-shadow-[0_0_8px_rgba(169,155,232,0.55)]' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isActive ? '2.2' : '1.85' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $item['icon'] !!}
                    </svg>
                    @if ($badge > 0)
                        <span class="absolute -right-2 -top-1.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-warning px-1 text-[9px] font-bold leading-none text-canvas shadow">
                            {{ $badge > 99 ? '99+' : $badge }}
                        </span>
                    @endif
                </span>
                <span class="max-w-full truncate text-[9px] font-medium leading-tight tracking-tight min-[380px]:text-[10px] {{ $isActive ? 'text-white' : 'text-ink-muted' }}">
                    {{ $shortLabel }}
                </span>
            </a>
        @endforeach

        @if ($hasMore)
            <button
                type="button"
                data-glass-sheet-toggle="glass-more-sheet"
                class="relative z-10 flex min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5 transition duration-200 active:scale-95 min-[380px]:px-1.5 min-[380px]:py-2 {{ $moreActive ? 'liquid-glass-pill-active text-white' : 'text-ink-secondary hover:text-ink' }}"
                aria-label="Menu lainnya"
            >
                <svg class="h-[18px] w-[18px] min-[380px]:h-[19px] min-[380px]:w-[19px] {{ $moreActive ? 'text-lavender-light' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $moreActive ? '2.2' : '1.85' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <span class="text-[9px] font-medium leading-tight tracking-tight min-[380px]:text-[10px] {{ $moreActive ? 'text-white' : 'text-ink-muted' }}">Menu</span>
            </button>
        @endif
    </nav>
</div>
