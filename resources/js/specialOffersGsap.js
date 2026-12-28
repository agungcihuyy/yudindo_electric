import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const initSpecialOffersGsap = () => {
    const section = document.getElementById('penawaran');
    if (! section) {
        return;
    }

    const track = section.querySelector('[data-offers-gsap-track]');
    const desktopCopies = Array.from(section.querySelectorAll('[data-offers-copy-desktop]'));
    const mobileCopies = Array.from(section.querySelectorAll('[data-offers-copy-mobile]'));
    const progressBar = section.querySelector('[data-offers-progress-bar]');
    const orbitRings = section.querySelector('[data-offers-orbit-rings]');

    if (! track || desktopCopies.length === 0) {
        return;
    }

    // 5 Cinematic 3D Keyframes — full uncropped silhouette -> top blades -> exploded motor -> speed control -> sturdy body & weighted base
    const keyframes = [
        // 0: Full Stand Fan — bold full-height framing with clean top & bottom margin (text on left)
        { theta: 0, phi: 81, radius: 3.78, tx: 0, ty: 0.99, tz: 0, fov: 35, explode: 0, offsetX: 12 },
        // 1: Top Section — smooth glide up to the 16" aluminum blades & circular head (text on right)
        { theta: 24, phi: 76, radius: 2.72, tx: 0, ty: 1.46, tz: 0.04, fov: 34, explode: 0, offsetX: -12 },
        // 2: Exploded Teardown — 3/4 engineering view exposing the 3D motor core cleanly (text on left)
        { theta: 56, phi: 77, radius: 3.05, tx: 0, ty: 1.46, tz: -0.02, fov: 35, explode: 1, offsetX: 12 },
        // 3: Speed Control Panel — smoothly reassembles & frames the 3-speed tactile panel on the left, copy on the right
        { theta: -16, phi: 81, radius: 2.32, tx: 0, ty: 1.09, tz: -0.02, fov: 33, explode: 0, offsetX: -13 },
        // 4: Sturdy Body & Weighted Base — elevated 3/4 view showcasing the steel/chrome column & 5-spoke weighted base (text on left)
        { theta: 20, phi: 70, radius: 2.62, tx: 0, ty: 0.48, tz: 0, fov: 35, explode: 0, offsetX: 12 },
    ];

    const totalStages = keyframes.length;

    const emitPose = (pose, progress, activeIndex) => {
        section.dispatchEvent(new CustomEvent('offers:gsap-update', {
            detail: {
                pose: { ...pose },
                progress,
                activeIndex,
            },
        }));
    };

    const mm = gsap.matchMedia();

    const buildTimeline = ({ isDesktop }) => {
        const pose = { ...keyframes[0], offsetX: isDesktop ? keyframes[0].offsetX : 0 };

        desktopCopies.forEach((el, idx) => {
            gsap.set(el, {
                autoAlpha: idx === 0 ? 1 : 0,
                y: idx === 0 ? 0 : 28,
            });
        });

        mobileCopies.forEach((el, idx) => {
            gsap.set(el, {
                autoAlpha: idx === 0 ? 1 : 0,
                y: idx === 0 ? 0 : 16,
            });
        });

        emitPose(pose, 0, 0);

        // Uses native CSS `position: sticky` on the inner 100svh stage (pin: false) so entering/leaving the section
        // is 100% GPU-composited with zero position:fixed snap or jank under Lenis smooth scroll!
        const tl = gsap.timeline({
            defaults: { ease: 'power2.inOut' },
            scrollTrigger: {
                trigger: track,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.55,
                invalidateOnRefresh: true,
                onUpdate: (self) => {
                    if (progressBar) {
                        progressBar.style.transform = `scaleX(${Math.max(0.05, self.progress).toFixed(4)})`;
                    }

                    if (orbitRings) {
                        orbitRings.style.transform = `rotate(${(self.progress * 75).toFixed(2)}deg)`;
                    }

                    const activeIndex = Math.min(
                        totalStages - 1,
                        Math.max(0, Math.round(self.progress * (totalStages - 1))),
                    );

                    emitPose(pose, self.progress, activeIndex);
                },
            },
        });

        // Stage 0 gentle breathing hold
        tl.to(pose, { theta: 6, duration: 0.45 });

        for (let i = 0; i < totalStages - 1; i++) {
            const next = keyframes[i + 1];
            const label = `stage-${i + 1}`;
            tl.addLabel(label);

            if (desktopCopies[i]) {
                tl.to(desktopCopies[i], { autoAlpha: 0, y: -24, duration: 0.45 }, label);
            }
            if (mobileCopies[i]) {
                tl.to(mobileCopies[i], { autoAlpha: 0, y: -12, duration: 0.4 }, label);
            }

            tl.to(pose, {
                theta: next.theta,
                phi: next.phi,
                radius: next.radius,
                tx: next.tx,
                ty: next.ty,
                tz: next.tz,
                fov: next.fov,
                explode: next.explode,
                offsetX: isDesktop ? next.offsetX : 0,
                duration: 1.0,
            }, label);

            if (desktopCopies[i + 1]) {
                tl.to(desktopCopies[i + 1], { autoAlpha: 1, y: 0, duration: 0.55 }, `${label}+=0.35`);
            }
            if (mobileCopies[i + 1]) {
                tl.to(mobileCopies[i + 1], { autoAlpha: 1, y: 0, duration: 0.5 }, `${label}+=0.32`);
            }

            const holdDrift = i + 1 === 2 ? 10 : (i + 1 === 4 ? 8 : 6);
            tl.to(pose, {
                theta: next.theta + holdDrift,
                duration: 0.45,
            });
        }

        window.__yudindoJumpOffersStage = (targetIdx) => {
            const st = tl.scrollTrigger;
            if (! st) {
                return;
            }

            const clamped = Math.max(0, Math.min(totalStages - 1, targetIdx));
            const fraction = totalStages > 1 ? clamped / (totalStages - 1) : 0;
            const destY = Math.round(st.start + fraction * (st.end - st.start));

            if (window.lenis && typeof window.lenis.scrollTo === 'function') {
                window.lenis.scrollTo(destY, { duration: 1.0 });
            } else {
                window.scrollTo({ top: destY, behavior: 'smooth' });
            }
        };

        return () => {
            tl.scrollTrigger?.kill();
            tl.kill();
        };
    };

    mm.add('(prefers-reduced-motion: no-preference) and (min-width: 1024px)', () => buildTimeline({ isDesktop: true }));
    mm.add('(prefers-reduced-motion: no-preference) and (max-width: 1023px)', () => buildTimeline({ isDesktop: false }));
    mm.add('(prefers-reduced-motion: reduce)', () => {
        desktopCopies.forEach((el, idx) => gsap.set(el, { autoAlpha: idx === 0 ? 1 : 0, y: 0 }));
        mobileCopies.forEach((el, idx) => gsap.set(el, { autoAlpha: idx === 0 ? 1 : 0, y: 0 }));
        emitPose(keyframes[0], 0, 0);
    });

    const headerItems = section.querySelectorAll('[data-offers-header-item]');
    if (headerItems.length > 0 && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        gsap.from(headerItems, {
            y: 28,
            opacity: 0,
            duration: 0.85,
            stagger: 0.12,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: section,
                start: 'top 78%',
                once: true,
            },
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSpecialOffersGsap);
} else {
    initSpecialOffersGsap();
}
