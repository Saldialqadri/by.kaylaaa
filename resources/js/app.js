import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, inView, stagger } from 'motion';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    // 1. Lenis Smooth Scroll synced with GSAP ScrollTrigger
    const lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    // 2. GSAP + ScrollTrigger: Judul muncul per kata saat discroll
    document.querySelectorAll('[data-split-words]').forEach((heading) => {
        const rawText = heading.textContent.trim();
        if (!rawText) {
            return;
        }

        const words = rawText.split(/\s+/);
        heading.innerHTML = words
            .map(
                (word) =>
                    `<span class="inline-block overflow-hidden align-bottom mr-[0.25em]"><span class="inline-block word-item">${word}</span></span>`
            )
            .join('');

        const wordEls = heading.querySelectorAll('.word-item');
        gsap.from(wordEls, {
            y: '105%',
            opacity: 0,
            duration: 0.65,
            ease: 'power3.out',
            stagger: 0.055,
            scrollTrigger: {
                trigger: heading,
                start: 'top 88%',
                once: true,
            },
        });
    });

    // 3. Motion: Animasi masuk card dan hover
    const motionCards = document.querySelectorAll('[data-motion-card]');
    if (motionCards.length > 0) {
        motionCards.forEach((card) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(18px)';
        });

        inView(
            '[data-motion-card]',
            (element) => {
                animate(
                    element,
                    { opacity: [0, 1], transform: ['translateY(18px)', 'translateY(0px)'] },
                    { duration: 0.45, easing: [0.22, 1, 0.36, 1] }
                );
            },
            { amount: 0.15 }
        );

        motionCards.forEach((card) => {
            card.addEventListener('mouseenter', () => {
                animate(card, { transform: 'translateY(-4px)' }, { duration: 0.22, easing: 'ease-out' });
            });
            card.addEventListener('mouseleave', () => {
                animate(card, { transform: 'translateY(0px)' }, { duration: 0.22, easing: 'ease-out' });
            });
        });
    }

    // Category dropdown toggle
    const catBtn = document.getElementById('all-categories-btn');
    const catMenu = document.getElementById('all-categories-menu');
    if (catBtn && catMenu) {
        catBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            catMenu.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!catMenu.contains(e.target) && !catBtn.contains(e.target)) {
                catMenu.classList.add('hidden');
            }
        });
    }

    // Mobile nav toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', () => {
            mobileDrawer.classList.toggle('hidden');
        });
    }
});
