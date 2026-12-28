const activeAnimations = new Set();
const lockedForms = new Map();
const loadingRegions = new WeakMap();
const removalKey = 'siakad-ui-removal';
let sharedSpotlight;
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function rollingDigitPositions(value) {
    const text = String(value).trim();
    return /^\d{1,9}$/.test(text) ? [...text].map(digit => 10 + Number(digit)) : null;
}

export function layoutDeltas(before, after) {
    const positions = new Map(before.map(item => [item.key, item]));
    return after.flatMap(item => {
        const old = positions.get(item.key);
        if (!old) return [];
        const x = old.x - item.x, y = old.y - item.y;
        return Math.abs(x) + Math.abs(y) > 1 ? [{ key: item.key, x, y }] : [];
    });
}

export function canRestoreRemoval(snapshot, path, keys, now = Date.now()) {
    return snapshot?.version === 1 && snapshot.path === path &&
        now >= snapshot.time && now - snapshot.time < 15000 &&
        typeof snapshot.deleted === 'string' && !keys.includes(snapshot.deleted) &&
        Array.isArray(snapshot.items) && snapshot.items.every(item =>
            item && typeof item.key === 'string' && Number.isFinite(item.x) && Number.isFinite(item.y));
}

function play(element, frames, options = {}) {
    if (reduceMotion() || !element.animate) return null;
    const animation = element.animate(frames, { duration: 560, easing: 'cubic-bezier(.22,.61,.36,1)', ...options });
    activeAnimations.add(animation);
    animation.finished.catch(() => {}).finally(() => { activeAnimations.delete(animation); animation.cancel(); });
    return animation;
}

function removalItems() {
    const items = new Map();
    document.querySelectorAll('.ui-content form').forEach(form => {
        if (form.querySelector('[name="_method"]')?.value.toUpperCase() !== 'DELETE') return;
        const node = form.closest('tr, .ui-schedule-item, [data-ui-layout-item]');
        if (!node || !node.getClientRects().length) return;
        const key = new URL(form.action, location.href).pathname;
        const rect = node.getBoundingClientRect();
        items.set(key, { key, x: rect.left + scrollX, y: rect.top + scrollY, node });
    });
    return [...items.values()].slice(0, 100);
}

function rememberRemoval(form) {
    if (form.querySelector('[name="_method"]')?.value.toUpperCase() !== 'DELETE') return;
    const items = removalItems();
    const deleted = new URL(form.action, location.href).pathname;
    if (!items.some(item => item.key === deleted)) return;
    try {
        sessionStorage.setItem(removalKey, JSON.stringify({
            version: 1, time: Date.now(), path: location.pathname + location.search, deleted,
            items: items.map(({ key, x, y }) => ({ key, x, y })),
        }));
    } catch { /* The submission still works when storage is unavailable. */ }
    items.find(item => item.key === deleted)?.node.classList.add('ui-item-pending');
}

function restoreRemoval() {
    let snapshot;
    try { snapshot = JSON.parse(sessionStorage.getItem(removalKey)); sessionStorage.removeItem(removalKey); } catch { return; }
    const items = removalItems();
    if (!canRestoreRemoval(snapshot, location.pathname + location.search, items.map(item => item.key))) return;
    const nodes = new Map(items.map(item => [item.key, item.node]));
    layoutDeltas(snapshot.items, items).forEach(delta => {
        if (Math.abs(delta.y) > innerHeight * 2) return;
        play(nodes.get(delta.key), [{ transform: `translate(${delta.x}px,${delta.y}px)` }, { transform: 'translate(0,0)' }], { duration: 680 });
    });
}

export function lockMotionForm(form) {
    if (!document.body.classList.contains('siakad-ui') || form.hasAttribute('data-unduh')) return false;
    if (lockedForms.has(form)) return true;
    document.querySelector('[data-ui-page-transition]')?.setAttribute('media', 'not all');
    rememberRemoval(form);
    const buttons = [];
    form.setAttribute('aria-busy', 'true');
    form.querySelectorAll('button[type="submit"],input[type="submit"]').forEach(button => {
        if (button.disabled) return;
        const state = { button, nodes: [...button.childNodes], aria: button.getAttribute('aria-label') };
        buttons.push(state);
        button.disabled = true;
        if (button.tagName === 'INPUT') return;
        const width = button.getBoundingClientRect().width;
        const label = document.createElement('span'); label.className = 'ui-morph-label';
        label.append(...state.nodes);
        const status = document.createElement('span'); status.className = 'ui-morph-status'; status.setAttribute('aria-hidden', 'true');
        const spinner = document.createElement('span'); spinner.className = 'ui-button-spinner'; status.append(spinner);
        const icon = label.querySelector('.material-symbols-outlined');
        const iconOnly = icon && label.textContent.trim() === icon.textContent.trim();
        const deleting = form.querySelector('[name="_method"]')?.value.toUpperCase() === 'DELETE';
        const message = deleting ? 'Menghapus…' : form.method.toLowerCase() === 'get' ? 'Memuat…' : 'Memproses…';
        if (!iconOnly && width >= 132) status.append(document.createTextNode(message));
        button.append(label, status);
        button.classList.add('ui-morph-button', 'is-loading');
        button.setAttribute('aria-label', `${message} ${label.textContent.trim()}`);
    });
    lockedForms.set(form, buttons);
    return true;
}

function resetForms() {
    document.querySelector('[data-ui-page-transition]')?.removeAttribute('media');
    lockedForms.forEach((buttons, form) => {
        buttons.forEach(({ button, nodes, aria }) => {
            if (button.tagName !== 'INPUT') button.replaceChildren(...nodes);
            button.disabled = false;
            button.classList.remove('ui-morph-button', 'is-loading');
            if (aria === null) button.removeAttribute('aria-label'); else button.setAttribute('aria-label', aria);
        });
        form.removeAttribute('aria-busy');
        delete form.dataset.mengirim; delete form.dataset.terkonfirmasi; delete form.dataset.confirming;
    });
    lockedForms.clear();
    document.querySelectorAll('.ui-item-pending').forEach(node => node.classList.remove('ui-item-pending'));
}

function loading(container) {
    const previous = loadingRegions.get(container);
    previous?.overlay.remove();
    const state = { inert: previous?.inert ?? container.inert, busy: previous ? previous.busy : container.getAttribute('aria-busy') };
    const overlay = document.createElement('div'); overlay.className = 'ui-region-skeleton'; overlay.setAttribute('aria-hidden', 'true');
    for (let index = 0; index < 6; index++) { const line = document.createElement('div'); line.className = 'ui-skeleton-line'; overlay.append(line); }
    state.overlay = overlay; loadingRegions.set(container, state);
    container.classList.add('ui-region-loading'); container.setAttribute('aria-busy', 'true'); container.inert = true; container.append(overlay);
    const current = () => container.isConnected && loadingRegions.get(container) === state;
    const finish = () => {
        if (!current()) return;
        overlay.remove(); container.classList.remove('ui-region-loading'); container.inert = state.inert;
        if (state.busy === null) container.removeAttribute('aria-busy'); else container.setAttribute('aria-busy', state.busy);
        loadingRegions.delete(container);
    };
    return { current, finish, replace(html) {
        if (!current()) return false;
        container.innerHTML = html; finish();
        if (!reduceMotion()) {
            container.classList.add('ui-region-transition'); container.append(overlay);
            const cleanup = () => {
                overlay.remove();
                if (!loadingRegions.has(container) && !container.querySelector('.ui-region-skeleton')) container.classList.remove('ui-region-transition');
            };
            const exit = play(overlay, [{ opacity: 1 }, { opacity: 0 }], { duration: 300 });
            if (exit) exit.finished.then(cleanup, cleanup); else cleanup();
            requestAnimationFrame(() => {
                if (!container.isConnected || loadingRegions.has(container)) return;
                [...container.children].filter(node => !node.classList.contains('ui-region-skeleton')).forEach(node =>
                    play(node, [{ opacity: .25, transform: 'translateY(6px)' }, { opacity: 1, transform: 'translateY(0)' }], { duration: 480 }));
            });
        }
        return true;
    } };
}

function closeDialog(dialog) {
    if (!dialog.open || dialog.dataset.closing) return;
    dialog.dataset.closing = 'true';
    const animation = play(dialog, [{ opacity: 1, transform: 'scale(1)' }, { opacity: 0, transform: 'scale(.97)' }], { duration: 300 });
    const finish = () => { delete dialog.dataset.closing; dialog.close(); };
    if (animation) animation.finished.then(finish, finish); else finish();
}

function flap(heading) {
    if (reduceMotion() || heading.dataset.flapReady) return;
    heading.dataset.flapReady = 'true';
    const label = [...heading.childNodes].map(node => node.nodeName === 'BR' ? ' ' : node.textContent).join('').replace(/\s+/g, ' ').trim();
    const visual = document.createElement('span'); visual.setAttribute('aria-hidden', 'true');
    [...heading.childNodes].forEach(node => {
        if (node.nodeName === 'BR') { visual.append(document.createElement('br')); return; }
        node.textContent.split(/(\s+)/).forEach(word => {
            if (!word.trim()) { visual.append(document.createTextNode(word)); return; }
            const outer = document.createElement('span'); outer.className = 'ui-flap-word';
            const base = document.createElement('span'); base.className = 'ui-flap-base'; base.textContent = word;
            const top = document.createElement('span'); top.className = 'ui-flap-top'; top.textContent = word;
            outer.append(base, top); visual.append(outer);
        });
    });
    heading.setAttribute('aria-label', label); heading.replaceChildren(visual);
    visual.querySelectorAll('.ui-flap-top').forEach((word, index) => {
        play(word, [{ transform: 'rotateX(-75deg)', opacity: .15 }, { transform: 'rotateX(0)', opacity: 1 }], { duration: 1000, delay: 160 + Math.min(index * 90, 450) });
    });
}


function startSpotlight() {
    const fine = window.matchMedia('(hover: hover) and (pointer: fine)');
    const aura = document.createElement('div'), glow = document.createElement('div');
    aura.className = 'ui-cursor-aura'; glow.className = 'ui-cursor-glow';
    const layers = document.body.classList.contains('siakad-ui') ? [aura] : [aura, glow];
    layers.forEach(node => { node.setAttribute('aria-hidden', 'true'); document.body.prepend(node); });
    let frame = 0, x = 0, y = 0, targetX = 0, targetY = 0, started = false;
    const stop = () => {
        cancelAnimationFrame(frame); frame = 0; started = false;
        layers.forEach(node => node.classList.remove('is-active'));
    };
    const tick = () => {
        frame = 0;
        if (reduceMotion() || !fine.matches || document.hidden) { stop(); return; }
        x += (targetX - x) * .2; y += (targetY - y) * .2;
        layers.forEach(node => { node.style.transform = `translate3d(${x}px,${y}px,0)`; node.classList.add('is-active'); });
        if (Math.abs(targetX - x) + Math.abs(targetY - y) > .2) frame = requestAnimationFrame(tick);
    };
    document.addEventListener('pointermove', event => {
        if (!fine.matches || reduceMotion()) return;
        targetX = event.clientX; targetY = event.clientY;
        if (!started) { x = targetX; y = targetY; started = true; }
        glow.classList.toggle('is-interactive', !!event.target.closest('a,button,summary'));
        if (!frame) frame = requestAnimationFrame(tick);
    }, { passive: true });
    document.documentElement.addEventListener('pointerleave', stop);
    document.addEventListener('visibilitychange', () => {
        document.body.classList.toggle('ui-motion-paused', document.hidden);
        if (document.hidden) stop();
    });
    fine.addEventListener('change', () => { if (!fine.matches) stop(); });
    window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', event => { if (event.matches) stop(); });
    return { stop };
}

export function startLoginMotion() {
    const login = document.querySelector('[data-ui-login-motion]');
    if (!login) return;
    document.body.classList.add('ui-login-motion');
    startSpotlight();
    if (reduceMotion()) return;
    if (!('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => { if (entry.isIntersecting) { observer.unobserve(entry.target); flap(entry.target); } });
    });
    login.querySelectorAll('[data-ui-flap]').forEach(heading => observer.observe(heading));
    window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', event => {
        if (event.matches) activeAnimations.forEach(animation => animation.cancel());
    });
}

export function startMotion() {
    if (!document.body.classList.contains('siakad-ui')) return;
    window.uiMotion = { loading, closeDialog };
    const content = document.querySelector('.ui-content, .ui-public-main');
    if (!content) return;
    const prepared = new WeakSet(), numbers = new WeakSet(), icons = new WeakSet();
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const events = new AbortController();
    const signal = events.signal;

    function roll(number) {
        if (numbers.has(number) || reduceMotion()) return;
        numbers.add(number);
        const value = number.textContent.trim(), digits = rollingDigitPositions(value);
        if (!digits) return;
        const accessible = document.createElement('span'); accessible.className = 'sr-only'; accessible.textContent = value;
        const visual = document.createElement('span'); visual.className = 'ui-odometer'; visual.setAttribute('aria-hidden', 'true');
        digits.forEach((position, index) => {
            const digit = document.createElement('span'); digit.className = 'ui-digit-window';
            const strip = document.createElement('span'); strip.className = 'ui-digit-strip';
            for (let n = 0; n < 20; n++) { const cell = document.createElement('span'); cell.textContent = String(n % 10); strip.append(cell); }
            const end = `translateY(-${position * 1.2}em)`; strip.style.transform = end; digit.append(strip); visual.append(digit);
            play(strip, [{ transform: 'translateY(0)' }, { transform: end }], { duration: 900, delay: index * 45 });
        });
        number.replaceChildren(accessible, visual);
    }

    const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const node = entry.target; observer.unobserve(node); node.removeAttribute('data-ui-reveal');
            if (node.matches('.ui-stat-value,[data-ui-number]')) roll(node);
            else {
                play(node, [{ opacity: .6, transform: 'translateY(5px)' }, { opacity: 1, transform: 'translateY(0)' }], { duration: 260, delay: Number(node.dataset.uiDelay || 0) });
                if (!document.documentElement.classList.contains('ui-soft-navigation')) node.querySelectorAll('[data-ui-flap]').forEach(flap);
            }
        });
    }, { threshold: 0, rootMargin: '0px 0px -16px 0px' }) : null;

    const iconObserver = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
        entries.forEach(entry => entry.target.classList.toggle('ui-icon-play', entry.isIntersecting));
    }, { threshold: 0 }) : null;

    const motionTargets = '.ui-page-hero,.ui-stat-card,.ui-admission-card,[data-ui-number],.ui-motion-icon';
    const within = (scope, selector) => [...(scope.matches(selector) ? [scope] : []), ...scope.querySelectorAll(selector)];
    function enhance(scope = content) {
        if (!scope.isConnected) return;
        const cards = within(scope, '.ui-page-hero,.ui-stat-card,.ui-admission-card');
        cards.forEach((node, index) => {
            if (prepared.has(node)) return;
            prepared.add(node); node.dataset.uiDelay = String(Math.min(index % 4 * 30, 90));
            if (observer && !reduceMotion() && !document.documentElement.classList.contains('ui-soft-navigation')) { node.setAttribute('data-ui-reveal', 'pending'); observer.observe(node); }
        });
        within(scope, '.ui-stat-value,[data-ui-number]').forEach(node => {
            if (!numbers.has(node)) { if (observer && !reduceMotion()) observer.observe(node); else numbers.add(node); }
        });
        within(scope, '.ui-motion-icon').forEach(node => {
            if (icons.has(node)) return; icons.add(node);
            if (iconObserver) iconObserver.observe(node);
        });
    }
    enhance();
    let queued = 0;
    const scopes = new Set();
    const mutations = new MutationObserver(records => {
        records.forEach(record => [...record.addedNodes].forEach(node => {
            if (node.nodeType === 1 && (node.matches(motionTargets) || node.querySelector(motionTargets))) scopes.add(node);
        }));
        if (queued || !scopes.size) return;
        queued = requestAnimationFrame(() => { queued = 0; scopes.forEach(scope => enhance(scope)); scopes.clear(); });
    });
    mutations.observe(content, { childList: true, subtree: true });

    const spotlight = sharedSpotlight ||= startSpotlight();
    content.querySelectorAll('.ui-hero-action').forEach(button => {
        button.classList.add('ui-magnetic');
        button.addEventListener('pointermove', event => {
            if (!finePointer.matches || reduceMotion()) return;
            const rect = button.getBoundingClientRect();
            button.style.setProperty('--magnet-x', `${(event.clientX - rect.left - rect.width / 2) * .06}px`);
            button.style.setProperty('--magnet-y', `${(event.clientY - rect.top - rect.height / 2) * .06}px`);
        }, { passive: true });
        button.addEventListener('pointerleave', () => { button.style.removeProperty('--magnet-x'); button.style.removeProperty('--magnet-y'); });
    });
    let scrollFrame = 0;
    const parallax = () => {
        scrollFrame = 0;
        const image = content.querySelector('.ui-ppdb-image img');
        if (!image || reduceMotion() || !finePointer.matches) return;
        const rect = image.parentElement.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > innerHeight) return;
        image.style.setProperty('--parallax-y', `${Math.max(-14, Math.min(14, (innerHeight / 2 - rect.top - rect.height / 2) * .035))}px`);
    };
    window.addEventListener('scroll', () => { if (!scrollFrame) scrollFrame = requestAnimationFrame(parallax); }, { passive: true, signal });
    prefersReduced.addEventListener('change', () => {
        if (!prefersReduced.matches) return;
        activeAnimations.forEach(animation => animation.cancel());
        content.querySelectorAll('[data-ui-reveal]').forEach(node => node.removeAttribute('data-ui-reveal'));
        spotlight.stop();
    }, { signal });
    window.addEventListener('pageshow', event => { if (event.persisted) resetForms(); }, { signal });
    requestAnimationFrame(() => {
        clearTimeout(window.uiBootFallback); document.documentElement.classList.remove('ui-booting');
        restoreRemoval(); parallax();
    });
    return () => {
        events.abort(); observer?.disconnect(); iconObserver?.disconnect(); mutations.disconnect();
        cancelAnimationFrame(queued); cancelAnimationFrame(scrollFrame); scopes.clear();
        activeAnimations.forEach(animation => animation.cancel()); resetForms();
    };
}
