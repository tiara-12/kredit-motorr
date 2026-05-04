@props(['name', 'label' => null, 'value' => null, 'required' => false, 'id' => null, 'onlyImage' => false])

@php
    $id = $id ?? 'img-' . Str::random(8);
    $isImage = false;
    $isPdf = false;
    if ($value) {
        $ext = strtolower(pathinfo($value, PATHINFO_EXTENSION));
        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
        $isPdf = $ext === 'pdf';
    }
@endphp

<div class="space-y-3" id="wrapper-{{ $id }}">
    @if ($label)
        <label class="block text-sm font-bold text-gray-700">
            {{ $label }} @if ($required) <span class="text-red-600">*</span> @endif
        </label>
    @endif

    <div id="container-{{ $id }}"
        class="{{ $value && ($isImage || $isPdf) ? 'flex' : 'hidden' }} relative group aspect-square w-full max-w-[160px] overflow-hidden rounded-2xl bg-gray-50 items-center justify-center transition-all duration-300">

        <img id="preview-{{ $id }}" src="{{ $value ? Storage::url($value) : '' }}"
            class="w-full h-full object-cover {{ $value && $isImage ? '' : 'hidden' }}">

        <div id="pdf-placeholder-{{ $id }}"
            class="flex flex-col items-center text-rp-navy {{ $value && $isPdf ? '' : 'hidden' }}">
            <i data-lucide="file-text" class="w-10 h-10 mb-1"></i>
            <span class="text-xs font-bold text-rp-navy">Dokumen PDF</span>
        </div>

        <div onclick="openImagePreview('{{ $id }}')"
            class="absolute inset-0 bg-rp-navy/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-center cursor-pointer">
            <i data-lucide="eye" class="w-5 h-5 text-white mb-1"></i>
            <p class="text-xs text-white font-bold">Lihat File</p>
        </div>
    </div>

    <input type="file" name="{{ $name }}" id="input-{{ $id }}"
        onchange="handleImageUploadPreview(this, '{{ $id }}', {{ $onlyImage ? 'true' : 'false' }})"
        accept="{{ $onlyImage ? 'image/*' : 'image/*,application/pdf' }}"
        class="block w-full text-xs text-gray-500 border border-gray-300 rounded-xl cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2.5 file:px-4 file:rounded-l-xl file:border-0 file:text-xs file:font-bold file:bg-rp-navy file:text-white hover:file:bg-black transition-all"
        {{ $required ? 'required' : '' }}>

    @pushOnce('scripts')
        <script>
            window.handleImageUploadPreview = function(input, id, onlyImage) {
                const container = document.getElementById('container-' + id);
                const preview = document.getElementById('preview-' + id);
                const pdfPlaceholder = document.getElementById('pdf-placeholder-' + id);

                if (input.files && input.files[0]) {
                    const file = input.files[0];
                    const reader = new FileReader();

                    if (onlyImage) {
                        if (!file.type.startsWith('image/')) {
                            RidePayAlert.error("Hanya file gambar yang diperbolehkan!");
                            input.value = '';
                            container.classList.add('hidden');
                            return;
                        }
                    } else {
                        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
                        if (!allowedTypes.includes(file.type)) {
                            RidePayAlert.error("Format file tidak didukung! Hanya diperbolehkan PDF atau Gambar.");
                            input.value = '';
                            container.classList.add('hidden');
                            return;
                        }
                    }

                    reader.onload = function(e) {
                        const result = e.target.result;

                        if (file.type.startsWith('image/')) {
                            preview.src = result;
                            preview.classList.remove('hidden');
                            pdfPlaceholder.classList.add('hidden');
                            container.classList.remove('hidden');
                            container.classList.add('flex');
                        } else if (file.type === 'application/pdf') {
                            preview.classList.add('hidden');
                            preview.src = result;
                            pdfPlaceholder.classList.remove('hidden');
                            container.classList.remove('hidden');
                            container.classList.add('flex');
                            if (window.lucide) lucide.createIcons();
                        }
                    }
                    reader.readAsDataURL(file);
                }
            }
        </script>
    @endpushOnce
</div>
