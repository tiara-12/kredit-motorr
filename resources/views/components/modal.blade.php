@props(['id', 'title', 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<div id="{{ $id }}" tabindex="-1" aria-hidden="true"
    onclick="if(event.target === this) closeModal('{{ $id }}')"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full bg-gray-900/60 animate-backdrop-in">
    <div class="relative p-4 w-full {{ $sizeClass }} max-h-full">
        <div class="relative bg-white rounded-2xl shadow overflow-hidden animate-modal-pop">
            <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-100 rounded-t bg-white">
                <h3 class="text-lg font-bold text-gray-900 ">
                    {{ $title }}
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-50 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center transition-colors"
                    data-modal-hide="{{ $id }}"
                    onclick="closeModal('{{ $id }}')">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="p-4 md:p-6 bg-white">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
