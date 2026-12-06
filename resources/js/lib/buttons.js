// Click ripple for every .btn / .btn-brand / .btn-ghost / .btn-primary (site + admin). Styles: .btn-ripple in app.css.
const BTN = '.btn, .btn-brand, .btn-ghost, .btn-primary';

export function installButtonRipple() {
    document.addEventListener('pointerdown', (e) => {
        const b = e.target.closest?.(BTN);
        if (!b || b.disabled || b.getAttribute('aria-busy') === 'true') return;
        const r = b.getBoundingClientRect();
        const size = Math.max(r.width, r.height);
        const s = document.createElement('span');
        s.className = 'btn-ripple';
        s.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - r.left - size / 2}px;top:${e.clientY - r.top - size / 2}px`;
        b.appendChild(s);
        s.addEventListener('animationend', () => s.remove());
    }, { passive: true });
}
