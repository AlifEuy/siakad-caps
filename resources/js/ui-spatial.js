// A small, on-demand depth interaction. No render loop runs while the pointer is idle.
export function startSpatialInterface() {
    const content = document.querySelector('.siakad-ui .ui-content,.siakad-ui .ui-public-main');
    if (!content) return;
    const fine = matchMedia('(hover: hover) and (pointer: fine)');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const events = new AbortController();
    const passive = { passive: true, signal: events.signal };
    let active = null, bounds = null, frame = 0;
    let x = 0, y = 0, targetX = 0, targetY = 0;

    const clear = () => {
        if (frame) cancelAnimationFrame(frame);
        frame = 0;
        if (active) {
            active.style.removeProperty('--depth-rx');
            active.style.removeProperty('--depth-ry');
            active.classList.remove('ui-depth-active');
        }
        active = bounds = null;
        x = y = targetX = targetY = 0;
    };
    const render = () => {
        frame = 0;
        if (!active || !active.isConnected || document.hidden || reduced.matches || !fine.matches) { clear(); return; }
        x += (targetX - x) * .16;
        y += (targetY - y) * .16;
        active.style.setProperty('--depth-rx', `${x.toFixed(3)}deg`);
        active.style.setProperty('--depth-ry', `${y.toFixed(3)}deg`);
        if (Math.abs(targetX - x) + Math.abs(targetY - y) > .015) frame = requestAnimationFrame(render);
        else if (!targetX && !targetY) clear();
    };
    content.addEventListener('pointermove', event => {
        if (!fine.matches || reduced.matches || event.pointerType === 'touch') return;
        const card = event.target.closest('.ui-exploded,.ui-academic-scene');
        if (!card) { targetX = targetY = 0; if (active && !frame) frame = requestAnimationFrame(render); return; }
        if (card !== active) {
            clear(); active = card; bounds = card.getBoundingClientRect(); card.classList.add('ui-depth-active');
        }
        const limit = card.matches('.ui-academic-scene') ? 9 : 1.4;
        const horizontal = Math.max(-1,Math.min(1,(event.clientX - bounds.left) / Math.max(bounds.width,1) * 2 - 1));
        const vertical = Math.max(-1,Math.min(1,(event.clientY - bounds.top) / Math.max(bounds.height,1) * 2 - 1));
        targetX = -vertical * limit; targetY = horizontal * limit;
        if (!frame) frame = requestAnimationFrame(render);
    }, passive);
    content.addEventListener('pointerleave', () => { targetX = targetY = 0; if (active && !frame) frame = requestAnimationFrame(render); }, passive);
    reduced.addEventListener('change', clear, { signal: events.signal });
    fine.addEventListener('change', clear, { signal: events.signal });
    document.addEventListener('visibilitychange', clear, { signal: events.signal });
    window.addEventListener('resize', clear, passive);
    window.addEventListener('scroll', clear, passive);
    let scenes;
    if ('IntersectionObserver' in window) {
        scenes = new IntersectionObserver(entries => entries.forEach(entry => {
            entry.target.dataset.uiSceneVisible = String(entry.isIntersecting);
        }));
        content.querySelectorAll('.ui-academic-scene').forEach(scene => scenes.observe(scene));
    }
    return () => { clear(); events.abort(); scenes?.disconnect(); };
}
