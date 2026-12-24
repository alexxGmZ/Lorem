import Chart from 'chart.js/auto';

const lineChartColorTokens = {
    '#0d6efd': '--ef-blue',
    '#198754': '--ef-green',
    '#dc3545': '--ef-red',
    '#3a94c5': '--ef-blue',
    '#8da101': '--ef-green',
    '#f85552': '--ef-red',
};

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

/**
 * Capture the original dataset colors before they are remapped.
 */
const sourceColorsFrom = (datasets) =>
    datasets.map(({ borderColor, backgroundColor }) => ({
        borderColor,
        backgroundColor,
    }));

/**
 * Resolve a Bootstrap hex color to the active Everforest token, if mapped.
 */
const resolveChartColor = (styles, color) => {
    const token = lineChartColorTokens[String(color).toLowerCase()];

    return token ? styles.getPropertyValue(token).trim() || color : color;
};

/**
 * Apply the active theme's palette colors to the chart datasets.
 */
const applyThemeColors = (datasets, sourceColors) => {
    const styles = getComputedStyle(document.body);

    datasets.forEach((dataset, index) => {
        dataset.borderColor = resolveChartColor(styles, sourceColors[index].borderColor);
        dataset.backgroundColor = resolveChartColor(styles, sourceColors[index].backgroundColor);
    });
};

document.addEventListener('alpine:init', () => {
    window.Alpine.data('lineChart', (data) => ({
        init() {
            const chartData = JSON.parse(JSON.stringify(data));
            const sourceColors = sourceColorsFrom(chartData.datasets);

            applyThemeColors(chartData.datasets, sourceColors);

            const chart = new Chart(this.$refs.canvas, {
                type: 'line',
                data: chartData,
                options: lineChartOptions,
            });

            // Keep the Chart.js instance off Alpine's reactive state.
            this.$el._chart = chart;
            this.$el._chartSourceColors = sourceColors;
            this.$el._chartThemeObserver = new MutationObserver(() => {
                applyThemeColors(chart.data.datasets, this.$el._chartSourceColors);
                chart.update();
            });
            this.$el._chartThemeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-bs-theme'],
            });
        },
        update(data) {
            const chartData = JSON.parse(JSON.stringify(data));
            const sourceColors = sourceColorsFrom(chartData.datasets);

            applyThemeColors(chartData.datasets, sourceColors);

            this.$el._chartSourceColors = sourceColors;
            this.$el._chart.data = chartData;
            this.$el._chart.update();
        },
        destroy() {
            this.$el._chartThemeObserver?.disconnect();
            this.$el._chart?.destroy();
        },
    }));
});
