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
    const orbitOuter = section.querySelector('[data-offers-orbit-outer]');
    const orbitDash = section.querySelector('[data-offers-orbit-dash]');
    const stageHalo = section.querySelector('[data-offers-halo]');
    const stageViewer = section.querySelector('[data-offers-stage-viewer]');

    if (! track || desktopCopies.length === 0) {
        return;
    }

    // 5 Cinematic 3D Keyframes tuned to kipas-krisbow.glb exact coordinates
    const keyframes = [
        // 0: Full Stand Fan — bold full-height framing with clean top & bottom margin (text on left)
        { theta: 0, phi: 81, radius: 3.78, tx: 0, ty: 0.98, tz: -0.08, fov: 35, explode: 0, offsetX: 12 },
        // 1: Top Section — smooth glide up to the 16" aluminum blades & circular head (text on right)
        { theta: 24, phi: 76, radius: 2.72, tx: 0, ty: 1.52, tz: 0.02, fov: 34, explode: 0, offsetX: -12 },
        // 2: Exploded Teardown — 3/4 engineering view exposing the 3D motor core cleanly (text on left)
        { theta: 56, phi: 77, radius: 3.12, tx: 0, ty: 1.52, tz: -0.02, fov: 35, explode: 1, offsetX: 12 },
        // 3: Speed Control Panel — smoothly reassembles & frames kotak_kontrol & tombol_1..3 on the left, copy on the right
        { theta: -16, phi: 81, radius: 2.32, tx: 0, ty: 1.10, tz: -0.12, fov: 33, explode: 0, offsetX: -13 },
        // 4: Sturdy Body & Weighted Base — elevated 3/4 view showcasing tiang_bawah/tiang_krom & 5-spoke alas (text on left)
        { theta: 20, phi: 70, radius: 2.62, tx: 0, ty: 0.48, tz: -0.15, fov: 35, explode: 0, offsetX: 12 },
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
            const side = el.dataset.stageSide === 'right' ? 1 : -1;
            const parts = el.querySelectorAll('[data-copy-part]');

            gsap.set(el, {
                autoAlpha: idx === 0 ? 1 : 0,
                x: idx === 0 ? 0 : side * 22,
                y: idx === 0 ? 0 : 24,
            });

            if (parts.length > 0) {
                gsap.set(parts, {
                    opacity: idx === 0 ? 1 : 0,
                    y: idx === 0 ? 0 : 16,
                });
            }
        });

        mobileCopies.forEach((el, idx) => {
            gsap.set(el, {
                autoAlpha: idx === 0 ? 1 : 0,
                y: idx === 0 ? 0 : 18,
                scale: idx === 0 ? 1 : 0.97,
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

                    if (orbitOuter) {
                        orbitOuter.style.transform = `rotate(${(self.progress * 85).toFixed(2)}deg)`;
                    }

                    if (orbitDash) {
                        orbitDash.style.transform = `rotate(${(-self.progress * 125).toFixed(2)}deg)`;
                    }

                    if (stageHalo) {
                        const haloScale = 1 + (Math.max(0, Math.min(1, pose.explode || 0)) * 0.14);
                        stageHalo.style.transform = `scale(${haloScale.toFixed(3)})`;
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
                const outSide = desktopCopies[i].dataset.stageSide === 'right' ? 1 : -1;
                tl.to(desktopCopies[i], {
                    autoAlpha: 0,
                    x: outSide * 12,
                    y: -24,
                    duration: 0.42,
                    ease: 'power2.in',
                }, label);
            }
            if (mobileCopies[i]) {
                tl.to(mobileCopies[i], {
                    autoAlpha: 0,
                    y: -14,
                    scale: 0.98,
                    duration: 0.38,
                    ease: 'power2.in',
                }, label);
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
                const nextEl = desktopCopies[i + 1];
                const nextParts = nextEl.querySelectorAll('[data-copy-part]');

                tl.to(nextEl, {
                    autoAlpha: 1,
                    x: 0,
                    y: 0,
                    duration: 0.56,
                    ease: 'power3.out',
                }, `${label}+=0.32`);

                if (nextParts.length > 0) {
                    tl.to(nextParts, {
                        opacity: 1,
                        y: 0,
                        duration: 0.46,
                        stagger: 0.055,
                        ease: 'power3.out',
                    }, `${label}+=0.35`);
                }
            }
            if (mobileCopies[i + 1]) {
                tl.to(mobileCopies[i + 1], {
                    autoAlpha: 1,
                    y: 0,
                    scale: 1,
                    duration: 0.5,
                    ease: 'power3.out',
                }, `${label}+=0.32`);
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
        desktopCopies.forEach((el, idx) => {
            gsap.set(el, { autoAlpha: idx === 0 ? 1 : 0, x: 0, y: 0 });
            gsap.set(el.querySelectorAll('[data-copy-part]'), { opacity: 1, y: 0 });
        });
        mobileCopies.forEach((el, idx) => gsap.set(el, { autoAlpha: idx === 0 ? 1 : 0, y: 0, scale: 1 }));
        emitPose(keyframes[0], 0, 0);
    });

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) {
        return;
    }

    // 1. Editorial Curtain Header Reveal
    const headerRules = section.querySelectorAll('[data-offers-header-rule]');
    const headerItems = section.querySelectorAll('[data-offers-header-item]');
    const titleLines = section.querySelectorAll('[data-offers-title-line]');
    if (headerItems.length > 0 || titleLines.length > 0) {
        const headerTl = gsap.timeline({
            scrollTrigger: {
                trigger: section,
                start: 'top 82%',
                once: true,
            },
        });

        if (headerRules.length > 0) {
            headerTl.from(headerRules, {
                scaleX: 0,
                duration: 0.75,
                ease: 'power3.out',
                clearProps: 'transform',
            }, 0);
        }

        if (headerItems[0]) {
            headerTl.from(headerItems[0], {
                y: 18,
                opacity: 0,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }, 0);
        }

        if (titleLines.length > 0) {
            headerTl.from(titleLines, {
                yPercent: 112,
                opacity: 0,
                duration: 0.92,
                stagger: 0.13,
                ease: 'power4.out',
                clearProps: 'transform,opacity',
            }, 0.08);
        }

        if (headerItems[1]) {
            headerTl.from(headerItems[1], {
                y: 26,
                opacity: 0,
                duration: 0.85,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }, 0.28);
        }
    }

    // 2. Stage Entrance Choreography (Top Bar + Orbit Rings Bloom + 3D Stage Glide)
    const stageIntro = section.querySelector('[data-offers-stage-intro]');
    const stageEntranceTl = gsap.timeline({
        scrollTrigger: {
            trigger: track,
            start: 'top 84%',
            once: true,
        },
    });

    if (stageIntro) {
        stageEntranceTl.from(stageIntro, {
            y: -18,
            opacity: 0,
            duration: 0.75,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        }, 0);
    }

    if (orbitRings) {
        stageEntranceTl.from(orbitRings, {
            scale: 0.8,
            opacity: 0,
            duration: 1.15,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        }, 0.05);
    }

    if (stageViewer) {
        stageEntranceTl.from(stageViewer, {
            y: 28,
            scale: 0.94,
            opacity: 0,
            duration: 1.0,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        }, 0.08);
    }

    // 3. Closing Offer Band Reveal
    const closingWrap = section.querySelector('[data-offers-closing]');
    const closingRule = section.querySelector('[data-offers-closing-rule]');
    const closingItems = section.querySelectorAll('[data-offers-closing-item]');
    if (closingWrap && closingItems.length > 0) {
        const closingTl = gsap.timeline({
            scrollTrigger: {
                trigger: closingWrap,
                start: 'top 84%',
                once: true,
            },
        });

        if (closingRule) {
            closingTl.from(closingRule, {
                scaleX: 0,
                opacity: 0,
                duration: 0.85,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }, 0);
        }

        closingTl.from(closingItems, {
            y: 30,
            scale: 0.97,
            opacity: 0,
            duration: 0.8,
            stagger: 0.085,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        }, 0.08);
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSpecialOffersGsap);
} else {
    initSpecialOffersGsap();
}
