import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate, inView } from 'motion';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    // 1. GSAP + ScrollTrigger: Judul muncul per kata saat discroll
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
            y: '100%',
            opacity: 0,
            duration: 0.5,
            ease: 'power2.out',
            stagger: 0.04,
            scrollTrigger: {
                trigger: heading,
                start: 'top 92%',
                once: true,
            },
        });
    });

    // 2. Motion: Animasi masuk card dan hover ringan
    const motionCards = document.querySelectorAll('[data-motion-card]');
    if (motionCards.length > 0) {
        inView(
            '[data-motion-card]',
            (element) => {
                animate(
                    element,
                    { opacity: [0.4, 1], transform: ['translateY(12px)', 'translateY(0px)'] },
                    { duration: 0.35, easing: [0.22, 1, 0.36, 1] }
                );
            },
            { amount: 0.1 }
        );

        motionCards.forEach((card) => {
            card.addEventListener('mouseenter', () => {
                animate(card, { transform: 'translateY(-3px)' }, { duration: 0.18, easing: 'ease-out' });
            });
            card.addEventListener('mouseleave', () => {
                animate(card, { transform: 'translateY(0px)' }, { duration: 0.18, easing: 'ease-out' });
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
