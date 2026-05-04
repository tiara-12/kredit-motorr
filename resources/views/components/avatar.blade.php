@props([
    'src' => null,
    'name' => '?',
    'size' => 'md',
    'variant' => 'navy',
    'rounded' => 'xl',
    'previewable' => false,
])

@php
    $initial = strtoupper(substr($name, 0, 1));

    $variants = [
        'navy' => 'bg-rp-navy text-white',
        'steel' => 'bg-rp-steel text-white',
        'gray' => 'bg-gray-100 text-gray-600',
        'purple' => 'bg-purple-600 text-white',
        'emerald' => 'bg-emerald-600 text-white',
    ];

    $sizes = [
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-base',
        'xl' => 'w-14 h-14 text-lg',
    ];

    $roundings = [
        'full' => 'rounded-full',
        'xl' => 'rounded-xl',
        '2xl' => 'rounded-2xl',
    ];

    $classes =
        'relative flex items-center justify-center font-bold shrink-0 transition-transform overflow-hidden ' .
        ($variants[$variant] ?? $variants['navy']) .
        ' ' .
        ($sizes[$size] ?? $sizes['md']) .
        ' ' .
        ($roundings[$rounded] ?? $roundings['xl']);

    if ($previewable && $src) {
        $classes .= ' cursor-pointer hover:opacity-90';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}
    @if ($previewable && $src) onclick="openImagePreview('{{ $src }}')" @endif>
    @if ($src)
        <img src="{{ $src }}"
            class="w-full h-full object-cover @if ($previewable) previewable @endif"
            @if ($previewable) data-label="{{ $name }}" @endif />
        
        @if ($previewable)
            <div class="absolute inset-0 bg-rp-navy/80 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                <i data-lucide="eye" class="w-4 h-4 text-white"></i>
            </div>
        @endif
    @else
        {{ $initial }}
    @endif
</div>
