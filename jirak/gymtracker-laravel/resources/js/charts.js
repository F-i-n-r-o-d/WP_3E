import {
    Chart,
    BarController,
    BarElement,
    LineController,
    LineElement,
    PointElement,
    DoughnutController,
    ArcElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend,
    Filler,
} from 'chart.js';

Chart.register(
    BarController, BarElement, LineController, LineElement, PointElement,
    DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend, Filler,
);

Chart.defaults.font.family = "Figtree, ui-sans-serif, system-ui, sans-serif";
Chart.defaults.color = '#71717a';
Chart.defaults.borderColor = '#f4f4f5';
Chart.defaults.plugins.tooltip.backgroundColor = '#18181b';
Chart.defaults.plugins.tooltip.padding = 10;
Chart.defaults.plugins.tooltip.cornerRadius = 8;
Chart.defaults.plugins.tooltip.titleFont = { weight: '600' };
Chart.defaults.maintainAspectRatio = false;

const number = new Intl.NumberFormat('cs-CZ', { maximumFractionDigits: 1 });

/**
 * Grafy se deklarují v Blade: <canvas data-chart='{"type": "...", "data": {...}, "unit": "kg"}'>.
 */
function initChart(canvas) {
    const config = JSON.parse(canvas.dataset.chart);
    const unit = config.unit ? ` ${config.unit}` : '';
    const isDoughnut = config.type === 'doughnut';

    new Chart(canvas, {
        type: config.type,
        data: config.data,
        options: {
            responsive: true,
            interaction: { mode: isDoughnut ? 'nearest' : 'index', intersect: false },
            plugins: {
                legend: {
                    display: isDoughnut || config.data.datasets.length > 1,
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 8, padding: 16 },
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const value = isDoughnut ? ctx.parsed : ctx.parsed.y;
                            const dsUnit = ctx.dataset.unit ?? unit.trim();
                            return ` ${ctx.dataset.label ?? ctx.label}: ${number.format(value)}${dsUnit ? ' ' + dsUnit : ''}`;
                        },
                    },
                },
            },
            ...(isDoughnut
                ? { cutout: '68%' }
                : {
                      scales: {
                          x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
                          y: {
                              beginAtZero: config.beginAtZero ?? true,
                              border: { display: false },
                              ticks: { callback: (v) => number.format(v) },
                          },
                      },
                  }),
            ...(config.options ?? {}),
        },
    });
}

document.querySelectorAll('canvas[data-chart]').forEach(initChart);
