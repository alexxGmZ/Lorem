<div>
    <div class="row g-3">
        <div class="col-12 col-lg-9 order-2 order-lg-1">
            <h3 class="mb-3 fw-bold">Posts</h3>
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
                                        <i class="bi bi-hand-thumbs-up"></i>
                                    </span>
                                    <span class="text-danger"> 0
                                        <i class="bi bi-hand-thumbs-down"></i>
                                    </span>
                                    <span class="text-secondary"> 0
                                        <i class="bi bi-chat-dots"></i>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger"> 0
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 w-100 text-center">
                        <p class="text-muted py-5 mb-0">
                            No posts yet.
                            <a href="">Create a Post.</a>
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
