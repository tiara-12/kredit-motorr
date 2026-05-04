@props(['label', 'value', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'bg-gray-50 border-gray-200 text-gray-900',
        'steel' => 'bg-rp-steel/5 border-rp-steel/10 text-rp-navy',
        'danger' => 'bg-red-50 border-red-100 text-red-800',
        'success' => 'bg-emerald-50 border-emerald-100 text-emerald-800',
    ];
    $variantClass = $variants[$variant] ?? $variants['default'];

    $labelColors = [
        'default' => 'text-gray-500',
        'steel' => 'text-rp-navy',
        'danger' => 'text-red-600',
        'success' => 'text-emerald-600',
    ];
    $labelColor = $labelColors[$variant] ?? $labelColors['default'];
@endphp

<div {{ $attributes->merge(['class' => "p-4 border rounded-xl text-center $variantClass"]) }}>
    <p class="text-xs font-bold {{ $labelColor }} font-bold text-gray-700 mb-1">{{ $label }}</p>
    <p class="text-base font-extrabold ">{{ $value }}</p>
</div>
