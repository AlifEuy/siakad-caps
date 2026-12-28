import { onPageCleanup } from './ui-page.js';

let chartsPromise, tablesPromise;
const charts = new Set();
export async function preparePageAssets(scope = document) {
    const pending = [];
    if (scope.querySelector('[id^="grafik-"]')) {
        chartsPromise ||= import('apexcharts').then(({ default: ApexCharts }) => {
            window.ApexCharts = class extends ApexCharts {
                constructor(element, options) {
                    super(element, { ...options, chart: { ...options.chart, animations: { enabled: false } } });
                    this.pageElement = element; this.pageRendered = false; charts.add(this);
                    element.style.minHeight = `${Number(options.chart?.height) || 240}px`;
                }
                render() {
                    const draw = () => { if (!this.pageElement.isConnected) return Promise.resolve(); this.pageRendered = true; return super.render(); };
                    if (!('IntersectionObserver' in window) || this.pageElement.getBoundingClientRect().top < innerHeight + 160) return draw();
                    return new Promise(resolve => {
                        this.pageResolve = resolve;
                        this.pageObserver = new IntersectionObserver(entries => {
                            if (!entries.some(entry => entry.isIntersecting)) return;
                            this.pageObserver.disconnect(); draw().then(resolve);
                        }, { rootMargin: '160px' });
                        this.pageObserver.observe(this.pageElement);
                    });
                }
                destroy() {
                    this.pageObserver?.disconnect(); this.pageResolve?.(); charts.delete(this);
                    if (this.pageRendered) return super.destroy();
                }
            };
        }).catch(error => { chartsPromise = null; throw error; });
        pending.push(chartsPromise);
    }
    if (scope.querySelector('table[id^="tabel-"]')) {
        tablesPromise ||= import('./ui-tables').catch(error => { tablesPromise = null; throw error; });
        pending.push(tablesPromise);
    }
    await Promise.all(pending);
    onPageCleanup(() => { [...charts].forEach(chart => { try { chart.destroy(); } catch (error) { console.warn('Grafik telah dilepas', error); } }); window.destroySiakadTables?.(); });
}
