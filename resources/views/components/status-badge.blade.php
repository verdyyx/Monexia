@props(['status'])

@php
    $config = match ($status) {
        'active' => ['label' => 'Aktif', 'class' => 'bg-income-soft text-income border-income/25'],
        'pending' => ['label' => 'Menunggu', 'class' => 'bg-warning-soft text-warning border-warning/25'],
        'rejected' => ['label' => 'Ditolak', 'class' => 'bg-expense-soft text-expense border-expense/25'],
        'inactive' => ['label' => 'Nonaktif', 'class' => 'bg-tile text-ink-secondary border-line-strong'],
        default => ['label' => ucfirst($status), 'class' => 'bg-tile text-ink-secondary border-line'],
    };
@endphp

<span {{ $attributes->merge(['class' => 'dp-badge border ' . $config['class']]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $config['label'] }}
</span>
