export function initCarousel() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-arrow-prev');
    const nextBtn = document.querySelector('.carousel-arrow-next');
    if (!slides.length) return;

    let current = 0;
    let timer;

    const goTo = (idx) => {
        const prevIdx = current;
        current = (idx + slides.length) % slides.length;

        slides.forEach(s => s.classList.remove('previous'));
        
        slides[prevIdx].classList.add('previous');
        slides[prevIdx].classList.remove('active');

        dots[prevIdx]?.classList.remove('active', 'bg-white');
        dots[prevIdx]?.classList.add('bg-white/40');

        slides[current].classList.add('active');
        dots[current]?.classList.add('active', 'bg-white');
        dots[current]?.classList.remove('bg-white/40');

        setTimeout(() => {
            slides[prevIdx].classList.remove('previous');
        }, 1500); 
    };

    const reset = () => {
        clearInterval(timer);
        timer = setInterval(() => goTo(current + 1), 6000);
    };

    prevBtn?.addEventListener('click', () => { goTo(current - 1); reset(); });
    nextBtn?.addEventListener('click', () => { goTo(current + 1); reset(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { goTo(i); reset(); }));

    goTo(0);
    reset();
}
