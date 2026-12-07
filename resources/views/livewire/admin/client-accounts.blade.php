<div>
    <h1 class="fw-bold">Client Accounts</h1>

    <div class="card border border-0 shadow mt-4 p-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created</th>
                            <th>Last Login</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clientList as $client)
                            <tr>
                                <td> {{ $client->id }} </td>
                                <td> {{ $client->name }} </td>
                                <td> {{ $client->email }} </td>
                                <td> {{ $client->created_at }} </td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
