import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-chart]').forEach((el) => {
        try {
            const config = JSON.parse(el.dataset.chart);
            if (config.type && config.data) {
                new Chart(el, config);
            }
        } catch (e) {
            console.error('Chart init error:', e);
        }
    });
});
