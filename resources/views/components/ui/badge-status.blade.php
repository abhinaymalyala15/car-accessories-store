@props([
    'variant' => 'default',
])

@php
    $variants = [
        'default' => 'bg-surface-light text-content-secondary ring-1 ring-border',
        'success' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
        'warning' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200',
        'danger' => 'bg-red-50 text-red-700 ring-1 ring-red-200',
        'info' => 'bg-accent-50 text-accent-600 ring-1 ring-accent-200',
    ];
    $class = 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ' . ($variants[$variant] ?? $variants['default']);
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</span>
