import { disposePage, pageSignal, runPageCallbacks } from './ui-page.js';
import { preparePageAssets } from './ui-assets.js';

export function dashboardDestination(href, origin) {
    try {
        const url = new URL(href, origin);
        if (url.origin !== origin || !/^\/(dashboard|admin|guru|orang-tua|profile|arsip)(\/|$)/.test(url.pathname)) return null;
        if (/\/(unduh|ekspor|pratinjau|bukti|tabel|table)([-/.]|$)/.test(url.pathname) || /\.(pdf|xlsx?|csv|zip|json)$/i.test(url.pathname)) return null;
        return url;
    } catch { return null; }
}
export function navigationClick(event, link, currentUrl) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return null;
    if (!link || link.hasAttribute('download') || link.hasAttribute('data-unduh') || link.hasAttribute('data-no-navigation') || (link.target && link.target !== '_self')) return null;
    const current = new URL(currentUrl), target = dashboardDestination(link.href, current.origin);
    if (!target || (target.pathname === current.pathname && target.search === current.search && target.hash)) return null;
    return target;
}
export function latestNavigation() {
    let current;
    return () => { current?.abort(); current = new AbortController(); return current; };
}

export function startDashboardNavigation() {
    const initial = document.querySelector('.ui-content[data-ui-shell]');
    if (!initial) return;
    const shell = initial.dataset.uiShell;
    const status = document.createElement('span'); status.className = 'sr-only'; status.setAttribute('role', 'status'); document.body.append(status);
    const begin = latestNavigation();
    let pending, scrollTimer;
    history.scrollRestoration = 'manual';
    const saveScroll = () => history.replaceState({ ...history.state, siakadScroll: [scrollX, scrollY] }, '', location.href);
    saveScroll();
    window.addEventListener('scroll', () => { clearTimeout(scrollTimer); scrollTimer = setTimeout(() => { if (!pending) saveScroll(); }, 120); }, { passive: true });

    const closeShellPanels = () => {
        document.dispatchEvent(new Event('siakad:navigation-start'));
        document.getElementById('pencarian-menu')?.close();
        const account = document.getElementById('tombol-akun');
        if (account?.getAttribute('aria-expanded') === 'true') account.click();
    };
    async function visit(url, { pop = false, scroll = [0, 0] } = {}) {
        if (!pop) saveScroll();
        const request = begin(); pending = request;
        const main = document.querySelector('.ui-content');
        main.setAttribute('aria-busy', 'true');
        const busy = setTimeout(() => { document.documentElement.classList.add('ui-navigation-busy'); status.textContent = 'Memuat halaman'; }, 120);
        closeShellPanels();
        try {
            const response = await fetch(url, { signal: request.signal, credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'text/html', 'X-Siakad-Navigation': '1' } });
            if (request.signal.aborted) return;
            if (!response.ok || !response.headers.get('content-type')?.includes('text/html')) throw new Error('Halaman perlu dimuat penuh');
            const parsed = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = parsed.querySelector('.ui-content[data-ui-shell]');
            if (!next || next.dataset.uiShell !== shell) { location.assign(response.url || url); return; }
            if (request.signal.aborted) return;
            const inlineScripts = [...next.querySelectorAll('script'), ...parsed.querySelectorAll('[data-ui-page-scripts] script')];
            inlineScripts.forEach(script => script.remove());
            disposePage();
            document.dispatchEvent(new Event('siakad:page-before-swap'));
            window.Alpine.mutateDom(() => {
                window.Alpine.destroyTree(main);
                const imported = document.importNode(next, true); imported.setAttribute('aria-busy', 'true');
                main.replaceWith(imported);
                const toasts = document.getElementById('toast-tumpuk'), nextToasts = parsed.getElementById('toast-tumpuk');
                if (toasts && nextToasts) { window.Alpine.destroyTree(toasts); toasts.replaceChildren(...[...nextToasts.childNodes].map(node => document.importNode(node, true))); window.Alpine.initTree(toasts); }
                window.Alpine.initTree(document.getElementById('isi-halaman'));
            });
            const token = next.dataset.uiCsrf;
            if (token) document.querySelector('meta[name="csrf-token"]').content = token;
            document.querySelector('.ui-toolbar-title').textContent = next.dataset.uiTitle;
            const navigation = parsed.querySelector('[data-ui-navigation]');
            if (navigation) {
                const states = new Map([...navigation.content.querySelectorAll('a')].map(link => [link.href, link]));
                document.querySelectorAll('#sidebar .ui-nav-link,#drawer .ui-nav-link').forEach(link => {
                    const state = states.get(link.href); if (!state) return;
                    link.className = state.className;
                    if (state.hasAttribute('aria-current')) link.setAttribute('aria-current', 'page'); else link.removeAttribute('aria-current');
                });
            }
            document.documentElement.classList.add('ui-soft-navigation');
            const destination = response.url || url;
            if (!pop) history.pushState({ siakadScroll: [0, 0] }, '', destination);
            document.title = next.dataset.uiDocumentTitle || document.title;
            inlineScripts.forEach(source => {
                if (source.src || (source.type && source.type !== 'text/javascript')) return;
                const script = document.createElement('script'); script.textContent = source.textContent; document.body.append(script); script.remove();
            });
            document.dispatchEvent(new Event('siakad:page-mounted'));
            window.scrollTo({ left: scroll[0], top: scroll[1], behavior: 'instant' });
            document.getElementById('isi-halaman').focus({ preventScroll: true });
            status.textContent = `${next.dataset.uiTitle} ditampilkan`;
            const signal = pageSignal();
            await preparePageAssets();
            if (!request.signal.aborted && !signal.aborted) await runPageCallbacks(signal);
            if (pop && !request.signal.aborted) window.scrollTo({ left: scroll[0], top: scroll[1], behavior: 'instant' });
        } catch (error) {
            if (request.signal.aborted) return;
            console.warn('Navigasi halaman menggunakan pemuatan penuh', error);
            location.assign(url);
        } finally {
            clearTimeout(busy);
            if (pending === request) {
                pending = null; document.documentElement.classList.remove('ui-navigation-busy');
                document.querySelector('.ui-content')?.removeAttribute('aria-busy');
            }
        }
    }
    document.addEventListener('click', event => {
        const link = event.target.closest('a[href]');
        if (!link?.closest('#sidebar,#drawer,.ui-content,.ui-menu-results,.ui-toolbar')) return;
        const destination = navigationClick(event, link, location.href);
        if (!destination) return;
        event.preventDefault();
        if (destination.href === location.href && !pending) return;
        visit(destination.href);
    });
    window.addEventListener('popstate', event => {
        if (!dashboardDestination(location.href, location.origin)) { location.reload(); return; }
        visit(location.href, { pop: true, scroll: event.state?.siakadScroll || [0, 0] });
    });
}
