@props([
    'value' => 0,
    'color' => 'navy',
    'height' => '3',
])

@php
    $colors = [
        'navy' => 'bg-rp-navy',
        'steel' => 'bg-rp-steel',
        'success' => 'bg-emerald-500',
        'danger' => 'bg-red-500',
        'warning' => 'bg-amber-500',
    ];
    $colorClass = $colors[$color] ?? $colors['navy'];
@endphp

<div {{ $attributes->merge(['class' => "w-full bg-gray-100 rounded-full h-$height"]) }}>
    <div class="{{ $colorClass }} h-{{ $height }} rounded-full transition-all duration-1000"
        style="width: {{ $value }}%"></div>
</div>
