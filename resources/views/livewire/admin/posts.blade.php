<div>
    <h1 class="fw-bold">Posts</h1>

    <div class="card border-0 shadow rounded-4 mt-4 p-3">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Admin Posts</h2>
            <div class="mb-3 d-flex justify-content-between">
                <div class="position-relative">
                    <i class="bi bi-search text-primary position-absolute top-50 end-0 translate-middle-y me-2"></i>
                    <input type="search" wire:model.live.debounce.300ms="adminPostsSearch" placeholder="Search..."
                        aria-label="Search admin posts" class="border border-primary ps-2 pe-4 rounded rounded-pill">
                </div>
                <button type="button" wire:click="" data-bs-toggle="modal" data-bs-target="#addEditAdminPost"
                    class="btn btn-outline-success btn-sm rounded rounded-pill">
                    <i class="bi bi-plus-lg"></i>
                    <b>Create Post</b>
                </button>
            </div>
            <div id="adminPostTablePaginationSelector" class="d-flex align-items-center gap-2 mb-2">
                <label for="adminPostsPaginationCount">Rows:</label>
                <select id="adminPostsPaginationCount" wire:model.live="adminPostsPaginationCount"
                    class="form-select rounded-4 border-2 w-auto">
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
            </div>
            <div class="mb-3">
                {{ $adminPosts->links(data: ['scrollTo' => false]) }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">Admin posts</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col" class="text-center">Reception</th>
                            <th scope="col">Caption</th>
                            <th scope="col" class="text-center">Author</th>
                            <th scope="col" class="text-center">Created</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adminPosts as $post)
                            <tr>
                                <th scope="row">{{ $post->id }}</th>
                                <td>
                                    <div class="d-flex gap-3 justify-content-center">
                                        <span class="text-primary"> 0
                                            <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                                            <span class="visually-hidden">likes</span>
                                        </span>
                                        <span class="text-danger"> 0
                                            <i class="bi bi-hand-thumbs-down" aria-hidden="true"></i>
                                            <span class="visually-hidden">dislikes</span>
                                        </span>
                                        <span class="text-secondary"> 0
                                            <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                            <span class="visually-hidden">comments</span>
                                        </span>
                                        <span class="text-danger"> 0
                                            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                                            <span class="visually-hidden">reports</span>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ Str::words($post->caption, 10, '...') }}</td>
                                <td class="text-center">{{ $post->poster->name }}</td>
                                <td class="text-center">{{ $post->created_at }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" title="Archive"
                                            aria-label="Archive post {{ $post->id }}" class="btn btn-warning">
                                            <i class="bi bi-archive-fill" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No posts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mb-3">
                {{ $adminPosts->links(data: ['scrollTo' => '#adminPostTablePaginationSelector']) }}
            </div>
        </div>
    </div>

    <div class="card border-0 shadow rounded-4 mt-4 p-3">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Client Posts</h2>
            <div class="mb-3 d-flex justify-content-between">
                <div class="position-relative">
                    <i class="bi bi-search text-primary position-absolute top-50 end-0 translate-middle-y me-2"></i>
                    <input type="search" wire:model.live.debounce.300ms="clientPostsSearch" placeholder="Search..."
                        aria-label="Search client posts" class="border border-primary ps-2 pe-4 rounded rounded-pill">
                </div>
            </div>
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
                    <caption class="visually-hidden">Client posts</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col" class="text-center">Reception</th>
                            <th scope="col">Caption</th>
                            <th scope="col" class="text-center">Author</th>
                            <th scope="col" class="text-center">Created</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clientPosts as $post)
                            <tr>
                                <th scope="row">{{ $post->id }}</th>
                                <td>
                                    <div class="d-flex gap-3 justify-content-center">
                                        <span class="text-primary"> 0
                                            <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                                            <span class="visually-hidden">likes</span>
                                        </span>
                                        <span class="text-danger"> 0
                                            <i class="bi bi-hand-thumbs-down" aria-hidden="true"></i>
                                            <span class="visually-hidden">dislikes</span>
                                        </span>
                                        <span class="text-secondary"> 0
                                            <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                            <span class="visually-hidden">comments</span>
                                        </span>
                                        <span class="text-danger"> 0
                                            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                                            <span class="visually-hidden">reports</span>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ Str::words($post->caption, 10, '...') }}</td>
                                <td class="text-center">{{ $post->poster->name }}</td>
                                <td class="text-center">{{ $post->created_at }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" title="Archive"
                                            aria-label="Archive post {{ $post->id }}" class="btn btn-warning">
                                            <i class="bi bi-archive-fill" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No posts found.</td>
                            </tr>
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
