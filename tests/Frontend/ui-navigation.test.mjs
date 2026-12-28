import test from 'node:test';
import assert from 'node:assert/strict';
import { dashboardDestination, navigationClick, latestNavigation } from '../../resources/js/ui-navigation.js';
import { disposePage, pageSignal, onPageCleanup } from '../../resources/js/ui-page.js';

const origin = 'https://school.test';
const link = (href, attrs = {}) => ({ href: new URL(href, origin).href, target: attrs.target || '', hasAttribute: name => Object.hasOwn(attrs, name) });
const click = { defaultPrevented: false, button: 0 };

test('menu navigation accepts authenticated UI routes and keeps query parameters', () => {
    assert.equal(dashboardDestination('/guru/nilai?rombel_id=4', origin).href, origin + '/guru/nilai?rombel_id=4');
    assert.equal(dashboardDestination('/orang-tua/portal', origin).pathname, '/orang-tua/portal');
});
test('public, cross-origin, download and partial data endpoints keep normal browser navigation', () => {
    for (const path of ['/login', '/ppdb', '/logout', 'https://outside.test/admin', '/admin/absensi/ekspor', '/guru/rapor/1/pratinjau-p5', '/admin/siswa/table', '/admin/laporan.xlsx']) {
        assert.equal(dashboardDestination(path, origin), null, path);
    }
});
test('modified clicks, downloads and target blank are never intercepted', () => {
    for (const event of [{ ...click, ctrlKey: true }, { ...click, metaKey: true }, { ...click, button: 1 }, { ...click, defaultPrevented: true }]) {
        assert.equal(navigationClick(event, link('/admin/siswa'), origin + '/dashboard'), null);
    }
    for (const attrs of [{ target: '_blank' }, { download: '' }, { 'data-unduh': '' }, { 'data-no-navigation': '' }]) {
        assert.equal(navigationClick(click, link('/admin/siswa', attrs), origin + '/dashboard'), null);
    }
});
test('same-page anchors remain native while ordinary menu links use content navigation', () => {
    assert.equal(navigationClick(click, link('/dashboard#ringkasan'), origin + '/dashboard'), null);
    assert.equal(navigationClick(click, link('/admin/siswa'), origin + '/dashboard').pathname, '/admin/siswa');
});
test('a newer menu request aborts earlier in-flight navigation', () => {
    const begin = latestNavigation(), first = begin(), second = begin();
    assert.equal(first.signal.aborted, true);
    assert.equal(second.signal.aborted, false);
    begin();
    assert.equal(second.signal.aborted, true);
});
test('leaving a page cancels page requests and disposes components once', () => {
    const previous = pageSignal(); let calls = 0;
    onPageCleanup(() => calls++);
    disposePage(); disposePage();
    assert.equal(previous.aborted, true);
    assert.equal(pageSignal().aborted, false);
    assert.equal(calls, 1);
});
