import './bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import VanillaTilt from 'vanilla-tilt';

gsap.registerPlugin(ScrollTrigger);

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function initAOS() {
    if (prefersReducedMotion()) {
        document.querySelectorAll('[data-aos]').forEach((el) => {
            el.removeAttribute('data-aos');
            el.removeAttribute('data-aos-delay');
            el.removeAttribute('data-aos-duration');
        });
        return;
    }

    AOS.init({
        duration: 800,
        easing: 'ease-in-out-cubic',
        once: true,
        offset: 64,
        delay: 0,
    });
}

function initHeroMotion() {
    const hero = document.getElementById('hero-section');
    if (!hero) return;

    const bg = document.getElementById('hero-bg-parallax');

    if (!prefersReducedMotion()) {
        if (bg) {
            gsap.fromTo(
                bg,
                { y: -36 },
                {
                    y: 48,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1.15,
                    },
                }
            );
        }

        const tl = gsap.timeline({ defaults: { ease: 'power2.out' } });
        tl.from('.hero-anim-title', {
            opacity: 0,
            y: 36,
            duration: 1,
        })
            .from(
                '.hero-anim-sub',
                {
                    opacity: 0,
                    y: 22,
                    duration: 0.7,
                },
                '-=0.6'
            )
            .from(
                '.hero-anim-btns .hero-anim-btn',
                {
                    opacity: 0,
                    y: 18,
                    duration: 0.55,
                    stagger: 0.1,
                },
                '-=0.45'
            );
    }
}

function destroyTilt() {
    document.querySelectorAll('[data-tilt]').forEach((el) => {
        if (el.vanillaTilt) {
            el.vanillaTilt.destroy();
        }
    });
}

function initTilt() {
    destroyTilt();

    if (prefersReducedMotion() || window.innerWidth < 768) {
        return;
    }

    const elements = document.querySelectorAll('[data-tilt]');
    if (!elements.length) return;

    VanillaTilt.init(elements, {
        max: 10,
        speed: 520,
        glare: true,
        'max-glare': 0.18,
        scale: 1.018,
        perspective: 1100,
        gyroscope: false,
    });
}

let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        initTilt();
        ScrollTrigger.refresh();
    }, 220);
});

document.addEventListener('DOMContentLoaded', () => {
    initAOS();
    initHeroMotion();
    initTilt();
});
