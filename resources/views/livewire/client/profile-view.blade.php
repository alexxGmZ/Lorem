<div>
    <div class="row g-5">
        <div class="col-12 col-lg-9 order-2 order-lg-1">
            <h1 class="h3 mb-3 fw-bold">Posts</h1>
            <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3 g-3">
                @forelse ($posts as $post)
                    <div class="col">
                        <div class="card h-100 overflow-hidden border border-0 shadow rounded rounded-4">
                            <div class="card-body flex-grow-1">
                                <p>
                                    {{ Str::words($post->caption, 20, '...') }}
                                </p>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <div class="d-flex gap-3">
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
                                </div>
                                <div class="d-flex justify-content-end align-items-center">
                                    <span class="text-danger"> 0
                                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                                        <span class="visually-hidden">reports</span>
                                    </span>
                                    <div class="dropdown">
                                        <button type="button" aria-label="Post options" data-bs-toggle="dropdown"
                                            aria-expanded="false" class="btn btn-sm rounded-4 border-0">
                                            <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li>
                                                <button type="button" class="btn btn-sm dropdown-item">
                                                    <i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Edit
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="btn btn-sm dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2" aria-hidden="true"></i>Delete
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 w-100 text-center">
                        <p class="text-muted py-5 mb-0">
                            No posts yet.
                            <a href="#">Create a Post.</a>
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-12 col-lg-3 order-1 order-lg-2">
            <div class="card border border-0 shadow rounded rounded-4">
                <div class="card-body">
                    <span>
                        <strong>Name:</strong> {{ auth()->user()->name }}
                    </span>

                    <span>
                        <strong>Email:</strong> {{ auth()->user()->email }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
