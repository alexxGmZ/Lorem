<div>
    <h1>Manage Staff Accounts</h1>

    <div class="card border border-0 shadow mt-4 p-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Last Login</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staffList as $staff)
                            <tr>
                                <td> {{ $staff->name }} </td>
                                <td> {{ $staff->email }} </td>
                                <td> {{ $staff->userRole->role }} </td>
                                <td> {{ $staff->created_at }} </td>
                                <td> {{ $staff->latestLogin?->created_at?->diffForHumans() ?? 'Never' }} </td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
