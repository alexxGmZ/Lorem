<div>
    <h1 class="fw-bold">Client Accounts</h1>

    <div class="card border border-0 shadow mt-4 p-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">Client accounts</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col" class="text-center">Posts</th>
                            <th scope="col" class="text-center">Created</th>
                            <th scope="col" class="text-center">Last Login</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clientList as $client)
                            <tr>
                                <th scope="row"> {{ $client->id }} </th>
                                <td> {{ $client->name }} </td>
                                <td> {{ $client->email }} </td>
                                <td class="text-center"> {{ $client->posts->count() }}</td>
                                <td class="text-center"> {{ $client->created_at }} </td>
                                <td class="text-center">
                                    {{ $client->latestLogin?->created_at?->diffForHumans() ?? 'Never' }} </td>
                                <td class="text-center"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No client accounts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
