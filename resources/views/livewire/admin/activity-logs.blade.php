<div>
    <h1 class="fw-bold">Activity Logs</h1>

    <div class="card border border-0 shadow rounded rounded-4 mt-4 p-3">
        <div class="card-body">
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
                                    <button type="button" class="btn btn-sm rounded-pill btn-secondary">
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
</div>
