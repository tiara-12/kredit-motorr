@props([
    'padding' => '6',
    'title' => null,
])

@php
    $paddingClasses = [
        '0' => 'p-0',
        '1' => 'p-1',
        '2' => 'p-2',
        '3' => 'p-3',
        '4' => 'p-4',
        '5' => 'p-5',
        '6' => 'p-6',
        '8' => 'p-8',
    ];
    $pClass = $paddingClasses[$padding] ?? 'p-6';
@endphp

<div {{ $attributes->merge(['class' => 'rp-card']) }}>
    @if($title)
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">{{ $title }}</h3>
        </div>
    @endif
    <div class="{{ $pClass }}">
        {{ $slot }}
    </div>
</div>
