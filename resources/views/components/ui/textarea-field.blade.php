@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'required' => false,
    'error' => null,
    'rows' => 3,
])

@php
    $inputId = $id ?? $name;
    $inputClass = 'mt-1 block w-full rounded-lg border border-border px-3 py-2 shadow-sm transition-colors duration-200 focus:border-accent-500 focus:outline-none focus:ring-1 focus:ring-accent-500 ';
    if ($error) $inputClass .= 'border-red-500 focus:border-red-500 focus:ring-red-500';
@endphp

<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-content-primary">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    <textarea
        name="{{ $name }}"
        id="{{ $inputId }}"
        rows="{{ $rows }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->except('class')->merge(['class' => $inputClass]) }}
    >{{ $slot }}</textarea>
    @if($error)
        <p class="mt-1 text-sm text-red-600">{{ $error }}</p>
    @endif
</div>
