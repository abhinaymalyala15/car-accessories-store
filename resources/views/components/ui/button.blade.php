@props(['variant' => 'primary', 'type' => 'button', 'href' => null, 'size' => 'md'])
@php
$sizes = ['sm' => 'btn-sm', 'md' => 'btn-md', 'lg' => 'btn-lg'];
$variants = [
    'primary' => 'btn-primary',
    'secondary' => 'btn-secondary',
    'outline' => 'btn-secondary',
    'ghost' => 'btn-ghost',
    'accent' => 'btn-primary',
];
$sizeClass = $sizes[$size] ?? '';
$variantClass = $variants[$variant] ?? 'btn-primary';
$classes = $variantClass . ' ' . $sizeClass;
@endphp
@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
