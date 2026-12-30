@props(['size' => 'md', 'showText' => true])

@php
    $boxClass = match ($size) {
        'sm' => 'h-8 w-8 rounded-lg',
        'lg' => 'h-11 w-11 rounded-2xl',
        default => 'h-9 w-9 rounded-xl',
    };
    $iconClass = match ($size) {
        'sm' => 'h-4 w-4',
        'lg' => 'h-6 w-6',
        default => 'h-5 w-5',
    };
    $textClass = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-xl',
        default => 'text-lg',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="{{ $boxClass }} inline-flex items-center justify-center bg-lavender text-canvas shadow-lavender-sm">
        <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 18V6l8 7 8-7v12"/>
            <path d="M9 18h6"/>
        </svg>
    </span>
    @if ($showText)
        <span class="{{ $textClass }} font-semibold tracking-tight text-ink">
            Monex<span class="text-lavender">ia</span>
        </span>
    @endif
</span>
