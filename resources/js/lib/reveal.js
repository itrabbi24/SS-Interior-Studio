// v-reveal: fades elements in as they enter the viewport. Optional value = delay in ms.
const io = typeof window !== 'undefined' && 'IntersectionObserver' in window
    ? new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -8% 0px' })
    : null;

export default {
    // v-reveal:img uses a clip-path curtain wipe instead of a fade (v4).
    mounted(el, { value, arg }) {
        if (!io) return;
        el.classList.add(arg === 'img' ? 'reveal-img' : 'reveal');
        if (value) el.style.transitionDelay = `${value}ms`;
        io.observe(el);
    },
    unmounted(el) { io?.unobserve(el); },
};
