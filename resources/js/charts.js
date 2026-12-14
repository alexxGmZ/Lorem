import Chart from 'chart.js/auto';

const lineChartOptions = {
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
};

document.addEventListener('alpine:init', () => {
    window.Alpine.data('lineChart', (data) => ({
        init() {
            const chart = new Chart(this.$refs.canvas, {
                type: 'line',
                data,
                options: lineChartOptions,
            });

            // Keep the Chart.js instance off Alpine's reactive state.
            this.$el._chart = chart;
        },
        update(data) {
            this.$el._chart.data = JSON.parse(JSON.stringify(data));
            this.$el._chart.update();
        },
        destroy() {
            this.$el._chart?.destroy();
        },
    }));
});
