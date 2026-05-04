@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
    'href' => null,
])

@php
    $variants = [
        'primary' => 'bg-rp-navy text-white hover:bg-gray-800 focus:ring-rp-navy/30',
        'secondary' => 'bg-white text-gray-900 border border-gray-200 hover:bg-gray-100 focus:ring-gray-100',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-200',
        'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-200',
        'steel' => 'bg-rp-steel text-white hover:bg-rp-steel/90 focus:ring-rp-steel/30',
        'ghost' => 'text-gray-500 hover:bg-gray-100 focus:ring-gray-100',
    ];

    $sizes = [
        'xs' => 'px-2 py-1 text-[10px]',
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $classes =
        'inline-flex items-center justify-center gap-2 font-bold rounded-xl transition-all focus:outline-none focus:ring-4 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap ' .
        ($variants[$variant] ?? $variants['primary']) .
        ' ' .
        ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <i data-lucide="{{ $icon }}"
                class="{{ $size === 'xs' ? 'w-3 h-3' : ($size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4') }}"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <i data-lucide="{{ $icon }}"
                class="{{ $size === 'xs' ? 'w-3 h-3' : ($size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4') }}"></i>
        @endif
        {{ $slot }}
    </button>
@endif
