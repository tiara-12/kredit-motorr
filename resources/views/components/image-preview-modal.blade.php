<div id="image-preview-modal" onclick="if(event.target === this) closeImagePreview()"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-gray-900/60 backdrop-blur-xl p-4 animate-fade-in cursor-zoom-out">

    <button type="button" onclick="closeImagePreview()"
        class="absolute top-6 right-6 text-white/60 hover:text-white transition-colors p-2.5 bg-black/20 hover:bg-black/40 rounded-full z-[120] cursor-pointer shadow-2xl border border-white/10">
        <i data-lucide="x" class="w-5 h-5"></i>
    </button>

    <div class="relative w-full max-w-7xl h-full flex items-center justify-center gap-4 lg:gap-10 px-4 cursor-default"
        onclick="event.stopPropagation()">

        <div class="desktop-nav hidden md:block shrink-0">
            <button id="prev-btn" onclick="navigatePreview(-1)"
                class="p-4 text-white/40 hover:text-white hover:bg-black/20 rounded-full transition-all flex items-center justify-center group">
                <i data-lucide="chevron-left" class="w-8 h-8 group-active:scale-90 transition-transform"></i>
            </button>
        </div>

        <div class="flex-1 flex flex-col items-center justify-center min-w-0 h-full py-20">
            <div id="preview-content-box" class="w-full h-full flex items-center justify-center relative">
                <div id="modal-image-container" class="hidden w-full h-full flex items-center justify-center">
                    <img id="modal-image" src=""
                        class="max-w-full max-h-full w-auto h-auto object-contain rounded-2xl shadow-2xl drop-shadow-2xl">
                </div>

                <div id="modal-pdf-container" class="hidden w-full h-full">
                    <iframe id="modal-pdf" src="" class="w-full h-full rounded-2xl shadow-2xl bg-white border-none"
                        frameborder="0"></iframe>
                </div>
            </div>

            <div id="modal-caption-container" class="mt-6 shrink-0">
                <div id="modal-caption"
                    class="text-white font-bold text-sm md:text-md bg-black/60 border border-white/20 backdrop-blur-xl px-6 py-2.5 rounded-full shadow-2xl">
                </div>
            </div>
        </div>

        <div class="desktop-nav hidden md:block shrink-0">
            <button id="next-btn" onclick="navigatePreview(1)"
                class="p-4 text-white/40 hover:text-white hover:bg-black/20 rounded-full transition-all flex items-center justify-center group">
                <i data-lucide="chevron-right" class="w-8 h-8 group-active:scale-90 transition-transform"></i>
            </button>
        </div>

        <div class="mobile-nav absolute bottom-10 left-0 right-0 hidden justify-center gap-12 md:hidden">
            <button onclick="navigatePreview(-1)"
                class="p-4 text-white bg-black/40 rounded-full shadow-2xl active:scale-95 transition-transform"><i
                    data-lucide="chevron-left" class="w-8 h-8"></i></button>
            <button onclick="navigatePreview(1)"
                class="p-4 text-white bg-black/40 rounded-full shadow-2xl active:scale-95 transition-transform"><i
                    data-lucide="chevron-right" class="w-8 h-8"></i></button>
        </div>
    </div>
</div>

@pushOnce('scripts')
    <script>
        let currentPreviewIndex = 0;
        let previewImages = [];

        window.openImagePreview = function(idOrSrc) {
            const allUploadContainers = document.querySelectorAll('[id^="container-"]');
            const allGenericPreviewables = document.querySelectorAll('.previewable');

            previewImages = [];

            const isPdf = (src) => {
                if (!src) return false;
                const s = src.toLowerCase();
                return s.endsWith('.pdf') || s.split('?')[0].endsWith('.pdf') || s.startsWith('data:application/pdf');
            };

            allUploadContainers.forEach((container) => {
                if (!container.classList.contains('hidden')) {
                    const imgId = container.id.replace('container-', '');
                    const img = document.getElementById('preview-' + imgId);
                    const label = container.closest('.space-y-3')?.querySelector('label');

                    let src = img?.src || img?.dataset.src;
                    
                    if (src && src !== window.location.href) {
                        previewImages.push({
                            id: imgId,
                            src: src,
                            type: isPdf(src) ? 'pdf' : 'image',
                            label: label ? label.innerText.replace(' *', '') : 'Preview File'
                        });
                    }
                }
            });

            allGenericPreviewables.forEach((el, index) => {
                let src = el.src || el.dataset.src || el.href;
                if (!src || src === window.location.href) return;

                const label = el.dataset.label || el.title || 'Preview File';
                const uniqueId = el.id || 'gen-' + index;

                if (!previewImages.find(p => p.src === src)) {
                    previewImages.push({
                        id: uniqueId,
                        src: src,
                        type: isPdf(src) ? 'pdf' : 'image',
                        label: label
                    });
                }
            });

            currentPreviewIndex = previewImages.findIndex(p => p.id === idOrSrc || p.src === idOrSrc);
            if (currentPreviewIndex === -1) currentPreviewIndex = 0;

            if (previewImages.length > 0) {
                updateModalContent();
                const modal = document.getElementById('image-preview-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        window.closeImagePreview = function() {
            const modal = document.getElementById('image-preview-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            document.getElementById('modal-pdf').src = '';
        }

        window.navigatePreview = function(direction) {
            currentPreviewIndex += direction;
            if (currentPreviewIndex >= previewImages.length) currentPreviewIndex = 0;
            if (currentPreviewIndex < 0) currentPreviewIndex = previewImages.length - 1;
            updateModalContent();
        }

        function updateModalContent() {
            const modalImgContainer = document.getElementById('modal-image-container');
            const modalPdfContainer = document.getElementById('modal-pdf-container');
            const modalImg = document.getElementById('modal-image');
            const modalPdf = document.getElementById('modal-pdf');
            const modalCaption = document.getElementById('modal-caption');

            const current = previewImages[currentPreviewIndex];
            if (current) {
                modalImgContainer.style.display = 'none';
                modalPdfContainer.style.display = 'none';
                modalPdf.src = '';

                if (current.type === 'pdf') {
                    modalPdfContainer.style.display = 'block';
                    modalPdf.src = current.src;
                } else {
                    modalImgContainer.style.display = 'flex';
                    modalImg.src = current.src;
                }
                modalCaption.innerText = current.label + ` (${currentPreviewIndex + 1}/${previewImages.length})`;
            }

            const navNeeded = previewImages.length > 1;

            document.querySelectorAll('.desktop-nav').forEach(nav => {
                nav.style.display = '';
                nav.classList.toggle('hidden', !navNeeded);
                nav.classList.toggle('md:block', navNeeded);
            });

            const mobileNav = document.querySelector('.mobile-nav');
            if (mobileNav) {
                mobileNav.style.display = '';
                mobileNav.classList.toggle('hidden', !navNeeded);
                mobileNav.classList.toggle('flex', navNeeded);
            }

            if (window.lucide) lucide.createIcons();
        }

        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('image-preview-modal');
            if (!modal || modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeImagePreview();
            if (e.key === 'ArrowRight') navigatePreview(1);
            if (e.key === 'ArrowLeft') navigatePreview(-1);
        });
    </script>
@endpushOnce
