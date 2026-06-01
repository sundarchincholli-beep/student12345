const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

$$('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = next;
        localStorage.setItem('theme', next);
    });
});

document.documentElement.dataset.theme = localStorage.getItem('theme') || 'light';

$$('[data-tab-target]').forEach((button) => {
    button.addEventListener('click', () => {
        const group = button.closest('[data-tabs]');
        $$('[data-tab-target]', group).forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        $$('[data-tab-panel]', group).forEach((panel) => {
            panel.hidden = panel.dataset.tabPanel !== button.dataset.tabTarget;
        });
    });
});

$$('[data-filter-table]').forEach((input) => {
    input.addEventListener('input', () => {
        const term = input.value.toLowerCase();
        const table = $(input.dataset.filterTable);
        $$('tbody tr', table).forEach((row) => {
            row.hidden = !row.textContent.toLowerCase().includes(term);
        });
    });
});

window.renderPerformanceChart = function renderPerformanceChart(canvasId, labels, marks) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || !window.Chart) return;
    new Chart(canvas, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Marks',
                data: marks,
                borderColor: '#146c94',
                backgroundColor: 'rgba(20,108,148,.12)',
                fill: true,
                tension: .35,
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, max: 100 } },
        },
    });
};

