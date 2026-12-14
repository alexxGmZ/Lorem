import './bootstrap';

import * as bootstrap from 'bootstrap';

import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Chart = Chart;

// workaround for admin/dashboard.
// about wire:navigate stuff
document.addEventListener('alpine:init', () => {
    window.Alpine.data('dashboardChart', (initial) => ({
        init() {
            const chart = new Chart(this.$refs.canvas, {
                type: 'line',
                data: initial,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                            },
                        },
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                    },
                },
            });

            // Keep the Chart.js instance off Alpine's reactive state.
            this.$el._chart = chart;

            this.$wire.$watch('loginAttemptsDays', async () => {
                const data = await this.$wire.loginAttemptsChart();

                chart.data = JSON.parse(JSON.stringify(data));
                chart.update();
            });
        },
        destroy() {
            this.$el._chart?.destroy();
        },
    }));
});
