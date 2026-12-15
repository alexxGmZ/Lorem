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
                    <option value="14">14</option>
                    <option value="30">30</option>
                    <option value="365">365</option>
                </select>
            </div>
            <div wire:ignore x-data="lineChart(@js($loginAttemptsChart))"
                x-on:activity-logs-chart-updated.window="update($event.detail.chart)" style="height: 320px"
                class="position-relative">
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>
    </div>

    <div class="card border border-0 shadow rounded rounded-4 mt-4 p-3">
        <div class="card-body">
            <div id="tablePaginationSelector" class="d-flex align-items-center gap-2 mb-2">
                <label for="paginationCount">Rows:</label>
                <select id="paginationCount" wire:model.live="paginationCount"
                    class="form-select rounded-4 border-2 w-auto">
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="mb-3">
                {{ $activityLogs->links(data: ['scrollTo' => false]) }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Log Name</th>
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
                                <td> {{ $log->log_name }} </td>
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
                {{ $activityLogs->links(data: ['scrollTo' => '#tablePaginationSelector']) }}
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
</div>
