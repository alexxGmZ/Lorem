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
                <canvas x-ref="canvas" role="img"
                    aria-label="Line chart of login attempts over the last {{ $loginAttemptsDays }} days"></canvas>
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
                    <caption class="visually-hidden">Activity logs</caption>
                    <thead>
                        <tr>
                            <th scope="col">Log Name</th>
                            <th scope="col">Description</th>
                            <th scope="col" class="text-center">Causer</th>
                            <th scope="col" class="text-center">Subject</th>
                            <th scope="col" aria-sort="{{ $createdSortDirection === 'asc' ? 'ascending' : 'descending' }}"
                                class="text-center">
                                <button type="button" wire:click="sortByCreated"
                                    class="btn btn-link link-body-emphasis fw-bold text-decoration-none p-0">
                                    Created
                                    <i class="bi {{ $createdSortDirection === 'asc' ? 'bi-sort-up' : 'bi-sort-down' }}"
                                        aria-hidden="true"></i>
                                </button>
                            </th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activityLogs as $log)
                            <tr>
                                <th scope="row"> {{ $log->log_name }} </th>
                                <td> {{ $log->description }} </td>
                                <td class="text-center"> {{ $log->causer?->name }} </td>
                                <td class="text-center">
                                    @if ($log->subject_id)
                                        <b>({{ $log->subject_id }})</b>
                                        {{ $this->subjectLabel($log) }}
                                    @endif
                                </td>
                                <td class="text-center"> {{ $log->created_at }} </td>
                                <td class="text-center">
                                    <button type="button" wire:click="loadLogDetails({{ $log->id }})"
                                        aria-label="View details for log {{ $log->id }}"
                                        class="btn btn-sm rounded-pill btn-secondary">
                                        <i class="bi bi-eye-fill" aria-hidden="true"></i>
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
        x-on:open-log-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()" role="dialog" aria-modal="true"
        aria-labelledby="logDetailsModalTitle" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h2 id="logDetailsModalTitle" class="modal-title h4 fw-bold">Log Details</h2>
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
