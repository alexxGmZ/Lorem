<div>
    <h1 class="fw-bold">Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-secondary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-calendar3 text-secondary me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    21 Reservations
                </span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-primary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-check text-primary me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    {{ $clientCount }} Clients
                </span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-danger bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-slash text-danger me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    0 Blocked
                </span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-success bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-gear text-success me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    {{ $staffCount }} Staff
                </span>
            </div>
        </div>
    </div>

    <div class="card border border-0 shadow rounded rounded-4">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Login Attempts</h2>
            <div class="d-flex align-items-center gap-2">
                <label for="loginAttemptsDays">Days:</label>
                <select id="loginAttemptsDays" wire:model.live="loginAttemptsDays"
                    class="form-select rounded-4 border-2 w-auto">
                    <option value="7">7</option>
                    <option value="30">30</option>
                    <option value="365">365</option>
                </select>
            </div>
            <div wire:ignore x-data="dashboardChart(@js($loginAttemptsChart))" class="position-relative" style="height: 320px">
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('dashboardChart', (initial) => ({
                init() {
                    const chart = new window.Chart(this.$refs.canvas, {
                        type: 'line',
                        data: initial,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                },
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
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
    </script>
</div>
