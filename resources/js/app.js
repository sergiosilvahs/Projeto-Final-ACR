

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const menuButton = document.querySelector('.menu-button');
menuButton?.addEventListener('click', () => document.body.classList.toggle('menu-open'));

const targets = document.querySelectorAll('.hero,.section-head,.card,.grid,.detail-grid');
targets.forEach((element, index) => {
    element.classList.add('reveal');
    element.style.setProperty('--delay', `${Math.min(index % 8, 7) * 55}ms`);
});

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });
    targets.forEach(element => observer.observe(element));
} else {
    targets.forEach(element => element.classList.add('revealed'));
}
