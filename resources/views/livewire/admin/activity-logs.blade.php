<div>
    <h1 class="fw-bold">Activity Logs</h1>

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
            <div wire:ignore x-data="activityLogsChart(@js($loginAttemptsChart))" class="position-relative" style="height: 320px">
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>
    </div>

    <div class="card border border-0 shadow rounded rounded-4 mt-4 p-3">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">
                <label for="paginationCount">Rows:</label>
                <select id="paginationCount" wire:model.live="paginationCount"
                    class="form-select rounded-4 border-2 w-auto">
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="mb-3">
                {{ $activityLogs->links() }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-center">Causer</th>
                            <th class="text-center">Subject</th>
                            <th class="text-center">Created</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activityLogs as $log)
                            <tr>
                                <td> {{ $log->description }} </td>
                                <td class="text-center"> {{ $log->causer?->name }} </td>
                                <td class="text-center">
                                    @if ($log->subject_id)
                                        <b>({{ $log->subject_id }})</b>
                                        {{ $log->subject?->name ?? ($log->getExtraProperty('old.name') ?? $log->getExtraProperty('attributes.name')) }}
                                    @endif
                                </td>
                                <td class="text-center"> {{ $log->created_at }} </td>
                                <td class="text-center">
                                    <button type="button" wire:click="loadLogDetails({{ $log->id }})"
                                        class="btn btn-sm rounded-pill btn-secondary">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $activityLogs->links() }}
            </div>
        </div>
    </div>

    <div id="logDetailsModal" wire:ignore.self
        x-on:open-log-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h3 class="fw-bold">Log Details</h3>
                </div>
                <div class="modal-body">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('activityLogsChart', (initial) => ({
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
