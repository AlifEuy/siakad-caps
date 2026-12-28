let controller = new AbortController();
let callbacks = typeof window === 'undefined' ? [] : (window.siakadPageQueue || []);
let cleanups = new Set();

export const pageSignal = () => controller.signal;
export function onPageCleanup(callback) { cleanups.add(callback); }
export function disposePage() {
    controller.abort();
    cleanups.forEach(callback => { try { callback(); } catch (error) { console.error('Gagal membersihkan komponen halaman', error); } });
    cleanups.clear(); callbacks = []; controller = new AbortController();
}
export async function runPageCallbacks(signal = controller.signal) {
    if (signal.aborted) return;
    const ready = callbacks; callbacks = [];
    for (const callback of ready) { if (signal.aborted) return; await callback(); }
}
if (typeof window !== 'undefined') {
    window.siakadPageQueue = null;
    window.siakadPage = callback => callbacks.push(callback);
    window.siakadFetch = (url, options = {}) => fetch(url, { ...options, signal: options.signal || controller.signal });
}
