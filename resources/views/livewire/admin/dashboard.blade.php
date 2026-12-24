<div>
    <h1 class="fw-bold">Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-secondary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-card-text text-secondary me-3" aria-hidden="true"></i>
                <div class="d-flex flex-column">
                    <span class="fs-5">Posts</span>
                    <span class="fs-1 fw-bold mb-0">
                        {{ $postCount }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-primary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-check text-primary me-3" aria-hidden="true"></i>
                <div class="d-flex flex-column">
                    <span class="fs-5">Clients</span>
                    <span class="fs-1 fw-bold mb-0">
                        {{ $clientCount }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-danger bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-slash text-danger me-3" aria-hidden="true"></i>
                <div class="d-flex flex-column">
                    <span class="fs-5">Blocked</span>
                    <span class="fs-1 fw-bold mb-0">
                        0
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-success bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-gear text-success me-3" aria-hidden="true"></i>
                <div class="d-flex flex-column">
                    <span class="fs-5">Staff</span>
                    <span class="fs-1 fw-bold mb-0">
                        {{ $staffCount }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card h-100 border border-0 shadow rounded rounded-4">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Login Attempts</h2>
                    <div class="d-flex align-items-center gap-2">
                        <label for="loginAttemptsDays">Days:</label>
                        <select id="loginAttemptsDays" wire:model.live="loginAttemptsDays"
                            class="form-select rounded-4 border-2 w-auto">
                            <option value="7">7</option>
                            <option value="14">14</option>
                            <option value="30">30</option>
                            <option value="365">365</option>
                        </select>
                    </div>
                    <div wire:ignore x-data="lineChart(@js($loginAttemptsChart))"
                        x-on:login-attempts-chart-updated.window="update($event.detail.chart)" style="height: 250px"
                        class="position-relative">
                        <canvas x-ref="canvas" role="img"
                            aria-label="Line chart of login attempts over the last {{ $loginAttemptsDays }} days"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card h-100 border border-0 shadow rounded rounded-4">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Post Metrics</h2>
                    <div class="d-flex align-items-center gap-2">
                        <label for="postMetricsDays">Days:</label>
                        <select id="postMetricsDays" wire:model.live="postMetricsDays"
                            class="form-select rounded-4 border-2 w-auto">
                            <option value="14">14</option>
                            <option value="30">30</option>
                            <option value="365">365</option>
                        </select>
                    </div>
                    <div wire:ignore x-data="lineChart(@js($postMetricsChart))"
                        x-on:post-metrics-chart-updated.window="update($event.detail.chart)" style="height: 250px"
                        class="position-relative">
                        <canvas x-ref="canvas" role="img"
                            aria-label="Line chart of daily posts and unique daily posters over the last {{ $postMetricsDays }} days"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
