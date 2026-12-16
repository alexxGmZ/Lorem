<div>
    <h1 class="fw-bold">Posts</h1>

    <div class="card border-0 shadow rounded-4 mt-4 p-3">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Client Posts</h2>
            <div id="clientPostTablePaginationSelector" class="d-flex align-items-center gap-2 mb-2">
                <label for="clientPostsPaginationCount">Rows:</label>
                <select id="clientPostsPaginationCount" wire:model.live="clientPostsPaginationCount"
                    class="form-select rounded-4 border-2 w-auto">
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="mb-3">
                {{ $clientPosts->links(data: ['scrollTo' => false]) }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th class="text-center">Reception</th>
                            <th>Caption</th>
                            <th class="text-center">Author</th>
                            <th class="text-center">Created</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clientPosts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td>
                                    <div class="d-flex gap-3 justify-content-center">
                                        <span class="text-primary"> 0
                                            <i class="bi bi-hand-thumbs-up"></i>
                                        </span>
                                        <span class="text-danger"> 0
                                            <i class="bi bi-hand-thumbs-down"></i>
                                        </span>
                                        <span class="text-secondary"> 0
                                            <i class="bi bi-chat-dots"></i>
                                        </span>
                                        <span class="text-danger"> 0
                                            <i class="bi bi-exclamation-triangle"></i>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ Str::words($post->caption, 10, '...') }}</td>
                                <td class="text-center">{{ $post->poster->name }}</td>
                                <td class="text-center">{{ $post->created_at }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" title="Archive" class="btn btn-warning">
                                            <i class="bi bi-archive-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $clientPosts->links(data: ['scrollTo' => '#clientPostTablePaginationSelector']) }}
            </div>
        </div>
    </div>
</div>
