@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => '-- Pilih --',
    'searchable' => false,
    'required' => false,
    'id' => null,
])

@php
    $id = $id ?? 'select-' . $name . '-' . Str::random(4);
    $selectedOption = null;

    if ($selected !== null && $selected !== '') {
        $selectedOption = collect($options)->first(function ($opt) use ($selected) {
            $val = $opt['value'] ?? ($opt['id'] ?? null);
            return (string) $val === (string) $selected;
        });
    }

    $displayText = $selectedOption
        ? $selectedOption['label'] ?? ($selectedOption['nama'] ?? $selectedOption['text'])
        : $placeholder;
    $initialValue = $selectedOption ? $selectedOption['value'] ?? $selectedOption['id'] : '';
@endphp

<div class="space-y-2 select-custom-container relative" id="container-{{ $id }}">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-bold text-gray-700">
            {{ $label }} {!! $required ? '<span class="text-red-500">*</span>' : '' !!}
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" id="input-{{ $id }}" value="{{ $initialValue }}"
        {{ $required ? 'required' : '' }}>

    <button id="{{ $id }}-button" data-dropdown-toggle="{{ $id }}-dropdown"
        data-dropdown-placement="bottom"
        onclick="const trigger = this; const dropdown = document.getElementById('{{ $id }}-dropdown'); dropdown.style.width = trigger.offsetWidth + 'px'; setTimeout(() => { document.getElementById('{{ $id }}-search')?.focus() }, 10); dropdown.dataset.focusedIndex = -1;"
        class="flex items-center justify-between w-full px-4 h-[46px] text-sm font-bold text-gray-900 bg-white border border-gray-200 rounded-xl hover:border-rp-steel/30 hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-rp-steel/5 transition-all duration-200 group"
        type="button">
        <span id="{{ $id }}-display"
            class="{{ $selectedOption ? 'text-gray-900' : 'text-gray-400 font-medium' }}">
            {{ $displayText }}
        </span>
        <i data-lucide="chevron-down"
            class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-transform duration-200"></i>
    </button>

    <!-- Dropdown menu -->
    <div id="{{ $id }}-dropdown"
        class="z-50 hidden bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden animate-fade-in"
        data-portal-id="{{ $id }}">
        @if ($searchable)
            <div class="p-3 border-b border-gray-50">
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input type="text" id="{{ $id }}-search"
                        class="block w-full p-2.5 ps-10 text-sm text-gray-900 border-none bg-gray-50 rounded-xl focus:ring-2 focus:ring-rp-steel/20 placeholder-gray-400 font-medium"
                        placeholder="Cari..." autocomplete="off">
                </div>
            </div>
        @endif

        <ul class="max-h-64 overflow-y-auto p-2 space-y-1 custom-scrollbar"
            aria-labelledby="{{ $id }}-button">
            @forelse($options as $opt)
                @php
                    $val = $opt['value'] ?? $opt['id'];
                    $lbl = $opt['label'] ?? ($opt['nama'] ?? $opt['text']);
                    $extraData = collect($opt)
                        ->except(['value', 'id', 'label', 'nama', 'text'])
                        ->map(function ($v, $k) {
                            return 'data-' . $k . '="' . $v . '"';
                        })
                        ->implode(' ');
                @endphp
                <li>
                    <button type="button"
                        onclick="selectOption('{{ $id }}', '{{ $val }}', '{{ $lbl }}', this)"
                        onmouseenter="setFocusedIndex('{{ $id }}', {{ $loop->index }})"
                        {!! $extraData !!}
                        class="option-item flex items-center w-full px-4 py-2 text-sm font-bold text-gray-600 rounded-xl transition-all text-left group">
                        <span class="flex-1">{{ $lbl }}</span>
                        @if ($initialValue == $val)
                            <i data-lucide="check" class="w-4 h-4 text-rp-navy shrink-0 ml-2"></i>
                        @endif
                    </button>
                </li>
            @empty
                <li class="px-4 py-8 text-center">
                    <i data-lucide="inbox" class="w-8 h-8 text-gray-200 mx-auto mb-2"></i>
                    <p class="text-xs text-gray-400 font-medium">Data tidak ditemukan</p>
                </li>
            @endforelse
        </ul>
    </div>
</div>

@pushOnce('scripts')
    <style>
        .option-item.is-focused {
            background-color: rgba(11, 31, 58, 0.05) !important;
            color: #0B1F3A !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-portal-id]').forEach(el => {
                document.body.appendChild(el);
            });
        });

        document.addEventListener('click', (e) => {
            const portaledDropdowns = document.querySelectorAll('[data-portal-id]');
            portaledDropdowns.forEach(dropdown => {
                if (dropdown.classList.contains('hidden')) return;

                const id = dropdown.id.replace('-dropdown', '');
                const trigger = document.getElementById(id + '-button');

                if (!dropdown.contains(e.target) && !trigger.contains(e.target)) {
                    if (typeof FlowbiteInstances !== 'undefined') {
                        const instance = FlowbiteInstances.getInstance('Dropdown', dropdown.id);
                        if (instance) instance.hide();
                    } else {
                        dropdown.classList.add('hidden');
                    }
                }
            });
        });

        function setFocusedIndex(id, rawIndex) {
            const dropdown = document.getElementById(id + '-dropdown');
            const visibleItems = Array.from(dropdown.querySelectorAll('li')).filter(li => li.style.display !== 'none');

            const targetBtn = dropdown.querySelectorAll('.option-item')[rawIndex];
            const visibleIndex = visibleItems.findIndex(li => li.contains(targetBtn));

            if (visibleIndex !== -1) {
                dropdown.dataset.focusedIndex = visibleIndex;
                updateHighlight(dropdown, visibleIndex);
            }
        }

        function updateHighlight(dropdown, index) {
            const visibleItems = Array.from(dropdown.querySelectorAll('li')).filter(li => li.style.display !== 'none');
            dropdown.querySelectorAll('.option-item').forEach(btn => btn.classList.remove('is-focused'));

            if (index >= 0 && visibleItems[index]) {
                const activeBtn = visibleItems[index].querySelector('button');
                activeBtn.classList.add('is-focused');
            }
        }

        function selectOption(id, value, label, el) {
            const input = document.getElementById('input-' + id);
            const display = document.getElementById(id + '-display');
            const dropdown = document.getElementById(id + '-dropdown');

            if (el) {
                Array.from(el.attributes).forEach(attr => {
                    if (attr.name.startsWith('data-')) {
                        input.setAttribute(attr.name, attr.value);
                    }
                });
            }

            input.value = value;
            display.innerText = label;
            display.classList.remove('text-gray-400', 'font-medium');
            display.classList.add('text-gray-900');

            if (typeof FlowbiteInstances !== 'undefined') {
                const dropdownInstance = FlowbiteInstances.getInstance('Dropdown', id + '-dropdown');
                if (dropdownInstance) dropdownInstance.hide();
            } else {
                dropdown.classList.add('hidden');
            }

            input.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            dropdown.querySelectorAll('.option-item i[data-lucide="check"]').forEach(el => el.remove());

            const selectedBtn = Array.from(dropdown.querySelectorAll('.option-item')).find(btn =>
                btn.getAttribute('onclick').includes(`'${value}'`)
            );

            if (selectedBtn) {
                const checkIcon = document.createElement('i');
                checkIcon.setAttribute('data-lucide', 'check');
                checkIcon.className = 'w-4 h-4 text-rp-navy shrink-0 ml-2';
                selectedBtn.appendChild(checkIcon);
                if (window.lucide) lucide.createIcons();
            }
        }

        document.addEventListener('input', (e) => {
            if (e.target.id && e.target.id.endsWith('-search')) {
                const id = e.target.id.replace('-search', '');
                const term = e.target.value.toLowerCase();
                const container = document.getElementById(id + '-dropdown');
                const items = container.querySelectorAll('li');

                items.forEach(item => {
                    const text = item.innerText.toLowerCase();
                    item.style.display = text.includes(term) ? 'block' : 'none';
                });

                container.dataset.focusedIndex = -1;
                updateHighlight(container, -1);
            }
        });

        document.addEventListener('keydown', (e) => {
            const activeEl = document.activeElement;
            if (!activeEl) return;

            let dropdown = activeEl.closest('[data-portal-id]');
            
            if (!dropdown) {
                const container = activeEl.closest('.select-custom-container');
                if (container) {
                    const id = container.id.replace('container-', '');
                    dropdown = document.getElementById(id + '-dropdown');
                }
            }

            if (!dropdown || dropdown.classList.contains('hidden')) return;

            const visibleItems = Array.from(dropdown.querySelectorAll('li')).filter(li => li.style.display !==
                'none');
            if (visibleItems.length === 0) return;

            let focusedIndex = parseInt(dropdown.dataset.focusedIndex || -1);

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                focusedIndex = (focusedIndex + 1) % visibleItems.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                focusedIndex = (focusedIndex - 1 + visibleItems.length) % visibleItems.length;
            } else if (e.key === 'Enter') {
                if (focusedIndex >= 0) {
                    e.preventDefault();
                    const btn = visibleItems[focusedIndex].querySelector('button');
                    btn.click();
                    return;
                }
            } else {
                return;
            }

            dropdown.dataset.focusedIndex = focusedIndex;
            updateHighlight(dropdown, focusedIndex);

            const activeBtn = visibleItems[focusedIndex].querySelector('button');
            activeBtn.scrollIntoView({
                block: 'nearest',
                behavior: 'smooth'
            });
        });
    </script>
@endpushOnce
