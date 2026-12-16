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
                            <th class="text-center">Posts</th>
                            <th class="text-center">Created</th>
                            <th class="text-center">Last Login</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clientList as $client)
                            <tr>
                                <td> {{ $client->id }} </td>
                                <td> {{ $client->name }} </td>
                                <td> {{ $client->email }} </td>
                                <td class="text-center"> {{ $client->posts->count() }}</td>
                                <td class="text-center"> {{ $client->created_at }} </td>
                                <td class="text-center"> {{ $client->latestLogin?->created_at?->diffForHumans() ?? 'Never' }} </td>
                                <td class="text-center"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
