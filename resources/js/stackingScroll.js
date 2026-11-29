const cards = Array.from(document.querySelectorAll('[data-stack-card]'));

if (cards.length > 0) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let frame = 0;

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

    const resetFaces = () => {
        cards.forEach((card) => {
            const face = card.querySelector('[data-stack-face]');

            if (face) {
                face.style.transform = '';
                face.style.opacity = '';
            }
        });
    };

    const paint = () => {
        frame = 0;

        if (reducedMotion.matches) {
            resetFaces();

            return;
        }

        const viewport = window.innerHeight;

        cards.forEach((card, index) => {
            const nextCard = cards[index + 1];
            const face = card.querySelector('[data-stack-face]');

            if (!face) {
                return;
            }

            const pin = Number.parseFloat(window.getComputedStyle(card).top) || 80;
            const nextTop = nextCard ? nextCard.getBoundingClientRect().top : viewport;
            const progress = clamp(1 - (nextTop - pin) / (viewport * 0.75), 0, 1);

            face.style.transform = `scale(${(1 - progress * 0.025).toFixed(4)})`;
            face.style.opacity = (1 - progress * 0.18).toFixed(4);
        });
    };

    const schedule = () => {
        if (!frame) {
            frame = window.requestAnimationFrame(paint);
        }
    };

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    reducedMotion.addEventListener?.('change', schedule);
    schedule();
}
