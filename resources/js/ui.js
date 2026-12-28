import { startMotion, startLoginMotion } from './ui-motion';
import { startSpatialInterface } from './ui-spatial';
import { startSchoolClock } from './ui-clock';

function startInterface() {
    if (!document.body.classList.contains('siakad-ui')) { startLoginMotion(); return; }
    startSchoolClock();

    const search = document.getElementById('pencarian-menu');
    const trigger = document.getElementById('tombol-cari-menu');
    if (search && trigger) {
        const field = search.querySelector('input');
        const results = search.querySelector('[data-menu-results]');
        const status = search.querySelector('[data-menu-status]');
        const menuLinks = () => [...document.querySelectorAll('#sidebar .ui-nav-link')].map(link => ({
            label: link.dataset.menuLabel || link.textContent.trim(),
            icon: link.dataset.menuIcon || link.querySelector('.material-symbols-outlined')?.textContent || 'arrow_forward',
            href: link.getAttribute('href'),
        }));
        function filterMenu() {
            const matches = menuLinks().filter(link => link.label.toLocaleLowerCase('id').includes(field.value.trim().toLocaleLowerCase('id')));
            results.replaceChildren();
            for (const item of matches) {
                const link = document.createElement('a');
                link.href = item.href;
                const icon = document.createElement('span');
                icon.className = 'material-symbols-outlined';
                icon.setAttribute('aria-hidden', 'true');
                icon.textContent = item.icon;
                const label = document.createElement('span');
                label.textContent = item.label;
                link.append(icon, label);
                results.append(link);
            }
            status.textContent = matches.length ? `${matches.length} halaman tersedia` : 'Halaman tidak ditemukan. Coba kata lain.';
        }
        function openSearch() {
            if (search.open) return;
            field.value = '';
            filterMenu();
            search.showModal();
            field.focus();
        }
        trigger.addEventListener('click', openSearch);
        const closeSearch = () => window.uiMotion ? window.uiMotion.closeDialog(search) : search.close();
        search.querySelector('[data-menu-close]').addEventListener('click', closeSearch);
        search.addEventListener('cancel', event => { event.preventDefault(); closeSearch(); });
        search.addEventListener('close', () => trigger.focus());
        search.addEventListener('click', event => {
            if (event.target !== search) return;
            const rect = search.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) closeSearch();
        });
        field.addEventListener('input', filterMenu);
        field.addEventListener('keydown', event => {
            if (event.key === 'ArrowDown') { event.preventDefault(); results.querySelector('a')?.focus(); }
            if (event.key === 'Enter') {
                const link = results.querySelector('a');
                if (link) { event.preventDefault(); link.click(); }
            }
        });
        document.addEventListener('keydown', event => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') { event.preventDefault(); openSearch(); }
        });
    }

    const tables = new Map();
    function prepareTables(scope) {
        for (const [table, observer] of tables) {
            if (!table.isConnected) { observer.disconnect(); tables.delete(table); }
        }
        scope.querySelectorAll('table').forEach(table => {
            if (!table.closest('.ui-content, .ui-public-main') || tables.has(table)) return;
            let wrapper = table.closest('.overflow-x-auto, .ui-table-scroll');
            if (!wrapper) { wrapper = document.createElement('div'); table.before(wrapper); wrapper.append(table); }
            wrapper.classList.add('ui-table-scroll');
            wrapper.setAttribute('role', 'region');
            wrapper.setAttribute('aria-label', 'Tabel data, geser ke samping untuk melihat kolom lainnya');
            let hint = wrapper.nextElementSibling;
            if (!hint?.classList.contains('ui-table-hint')) {
                hint = document.createElement('p'); hint.className = 'ui-table-hint';
                hint.textContent = '↔ Geser tabel untuk melihat kolom lainnya'; wrapper.after(hint);
            }
            const refresh = () => {
                const overflowing = wrapper.scrollWidth > wrapper.clientWidth + 2;
                wrapper.dataset.overflow = String(overflowing); hint.dataset.visible = String(overflowing);
                if (overflowing) wrapper.tabIndex = 0;
                else wrapper.removeAttribute('tabindex');
            };
            const observer = new ResizeObserver(refresh);
            observer.observe(wrapper); observer.observe(table); tables.set(table, observer); refresh();
        });
    }
    let content = document.querySelector('.ui-content, .ui-public-main');
    let tableObserver;
    const watchTables = () => {
        tableObserver?.disconnect();
        tables.forEach(observer => observer.disconnect()); tables.clear();
        if (!content) return;
        prepareTables(content);
        let scheduled = false;
        tableObserver = new MutationObserver(records => {
            if (scheduled || !records.some(record => [...record.addedNodes].some(node => node.nodeType === 1 && (node.matches('table') || node.querySelector('table'))))) return;
            scheduled = true;
            requestAnimationFrame(() => { scheduled = false; if (content?.isConnected) prepareTables(content); });
        });
        tableObserver.observe(content, { childList: true, subtree: true });
    };
    if (content) {
        watchTables();
    }

    document.querySelectorAll('[data-ui-focus-trap]').forEach(panel => {
        let opener = null;
        let wasOpen = false;
        const isOpen = () => panel.getAttribute('aria-hidden') !== 'true' && getComputedStyle(panel).display !== 'none';
        new MutationObserver(() => {
            const open = isOpen();
            if (open && !wasOpen) { opener = document.activeElement; panel.querySelector('button, a, input')?.focus(); }
            else if (!open && wasOpen && opener?.isConnected) opener.focus();
            wasOpen = open;
        }).observe(panel, {attributes: true, attributeFilter: ['class', 'style', 'aria-hidden']});
        panel.addEventListener('keydown', event => {
            if (event.key !== 'Tab' || !isOpen()) return;
            const items = [...panel.querySelectorAll('a[href],button:not(:disabled),input:not(:disabled),select,textarea,[tabindex="0"]')].filter(el => el.getClientRects().length);
            const first = items[0], last = items[items.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
        });
    });
    let stopMotion = startMotion(), stopSpatial = startSpatialInterface();
    document.addEventListener('siakad:page-before-swap', () => { stopMotion?.(); stopSpatial?.(); tableObserver?.disconnect(); });
    document.addEventListener('siakad:page-mounted', () => {
        content = document.querySelector('.ui-content'); watchTables();
        stopMotion = startMotion(); stopSpatial = startSpatialInterface();
    });
}

if (document.readyState !== 'complete') document.addEventListener('DOMContentLoaded', startInterface);
else startInterface();
