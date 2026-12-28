<div>
    <h1 class="fw-bold mb-3">My Posts</h1>

    <button type="button" class="btn btn-outline-success btn-sm rounded rounded-pill mb-4">
        <i class="bi bi-plus-lg"></i>
        Create Post
    </button>

    <div class="row g-5">
        <div class="col-12">
            @if ($posts->isEmpty())
                <div class="text-center">
                    <p class="text-muted py-5 mb-0">
                        No posts yet.
                        <a href="#">Create a Post.</a>
                    </p>
                </div>
            @else
                <div class="post-masonry">
                    @foreach ($posts as $post)
                        <div class="post-masonry-item">
                            <div class="card overflow-hidden border border-0 shadow rounded rounded-4">
                                <div class="card-body">
                                    <span title="{{ $post->created_at->format('M d, Y H:i') }}" class="text-secondary">
                                        <i class="bi bi-clock"></i>
                                        {{ $post->created_at->format('M d, Y H:i') }}
                                    </span>
                                    <p>
                                        {!! $post->caption !!}
                                    </p>
                                </div>

                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt=""
                                        class="d-block w-100 border" />
                                @endif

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
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
