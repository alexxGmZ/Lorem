<div>
    <h1 class="fw-bold">Posts</h1>

    <div class="card border border-0 shadow rounded rounded-4 p-3">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Post Metrics</h2>
            <div class="d-flex align-items-center gap-2">
                <label for="postMetricsDays">Days:</label>
                <select id="postMetricsDays" wire:model.live="postMetricsDays"
                    class="form-select rounded-4 border-2 w-auto">
                    <option value="14">14</option>
                    <option value="30">30</option>
                    <option value="365">365</option>
                </select>
            </div>
            <div wire:ignore x-data="lineChart(@js($postMetricsChart))"
                x-on:post-metrics-chart-updated.window="update($event.detail.chart)" style="height: 300px"
                class="position-relative">
                <canvas x-ref="canvas" role="img"
                    aria-label="Line chart of daily posts and unique daily posters over the last {{ $postMetricsDays }} days"></canvas>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow rounded-4 mt-4 p-3">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Admin Posts</h2>
            <div class="mb-3 d-flex justify-content-between">
                <div class="position-relative">
                    <i class="bi bi-search text-primary position-absolute top-50 end-0 translate-middle-y me-2"></i>
                    <input type="search" wire:model.live.debounce.300ms="adminPostsSearch" placeholder="Search..."
                        aria-label="Search admin posts" class="border border-primary ps-2 pe-4 rounded rounded-pill">
                </div>
                <button type="button" wire:click="resetPostForm" data-bs-toggle="modal"
                    data-bs-target="#addEditAdminPost" class="btn btn-outline-success btn-sm rounded rounded-pill">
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
                                        <span class="text-primary"> {{ $post->upvotes_count }}
                                            <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                                            <span class="visually-hidden">likes</span>
                                        </span>
                                        <span class="text-danger"> {{ $post->downvotes_count }}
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
                                <td>
                                    <div title="{{ $post->caption_text }}" class="post-caption-clamp"
                                        style="max-width: 30rem;">
                                        {!! $post->caption !!}
                                    </div>
                                </td>
                                <td class="text-center">{{ $post->poster->name }}</td>
                                <td class="text-center">{{ $post->created_at }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" wire:click="loadEditPost({{ $post->id }})"
                                            title="Edit post" aria-label="Edit post {{ $post->id }}"
                                            class="btn btn-outline-success">
                                            <i class="bi bi-pencil-fill" aria-hidden="true"></i>
                                        </button>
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
                                        <span class="text-primary"> {{ $post->upvotes_count }}
                                            <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                                            <span class="visually-hidden">likes</span>
                                        </span>
                                        <span class="text-danger"> {{ $post->downvotes_count }}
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
                                <td>
                                    <div title="{{ $post->caption_text }}" class="post-caption-clamp"
                                        style="max-width: 30rem;">
                                        {!! $post->caption !!}
                                    </div>
                                </td>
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

    <div id="addEditAdminPost" wire:ignore.self
        x-on:post-saved.window="bootstrap.Modal.getOrCreateInstance($el).hide()"
        x-on:open-admin-post-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()" class="modal fade">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h2 class="modal-title h4 fw-bold">
                        {{ $editingPostId ? 'Edit Post' : 'Create Post' }}
                    </h2>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold">Caption</label>
                        <div class="rounded-3 border @error('adminPostCaption') border-danger @enderror">
                            <div id="adminPostCaptionToolbar" class="d-flex gap-1 border-bottom p-1">
                                <button type="button" aria-label="Bold" class="btn btn-sm ql-bold">
                                    <i class="bi bi-type-bold" aria-hidden="true"></i>
                                </button>
                                <button type="button" aria-label="Italic" class="btn btn-sm ql-italic">
                                    <i class="bi bi-type-italic" aria-hidden="true"></i>
                                </button>
                                <button type="button" aria-label="Bullet list" value="bullet"
                                    class="btn btn-sm ql-list">
                                    <i class="bi bi-list-ul" aria-hidden="true"></i>
                                </button>
                                <button type="button" aria-label="Numbered list" value="ordered"
                                    class="btn btn-sm ql-list">
                                    <i class="bi bi-list-ol" aria-hidden="true"></i>
                                </button>
                                <button type="button" aria-label="Link" class="btn btn-sm ql-link">
                                    <i class="bi bi-link-45deg" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div id="adminPostCaption" wire:ignore x-data="quillEditor"
                                data-property="adminPostCaption" data-toolbar="adminPostCaptionToolbar"
                                data-placeholder="Write a caption…"
                                x-on:open-admin-post-modal.window="setContent($wire.adminPostCaption)"
                                x-on:post-form-reset.window="clear()" aria-label="Caption" style="min-height: 8rem"
                                class="border-0"></div>
                        </div>
                        @error('adminPostCaption')
                            <div class="invalid-feedback d-block" id="adminPostCaption-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="adminPostImage" class="fw-bold">Image</label>
                        <input id="adminPostImage" name="adminPostImage" wire:model="adminPostImage" type="file"
                            x-on:post-form-reset.window="$el.value = ''" accept="image/jpeg,image/png,image/webp"
                            class="form-control border border-2 @error('adminPostImage') is-invalid @enderror"
                            @error('adminPostImage') aria-invalid="true" aria-describedby="adminPostImage-error" @enderror>
                        @error('adminPostImage')
                            <div class="invalid-feedback d-block" id="adminPostImage-error">{{ $message }}</div>
                        @enderror
                        @if (
                            $adminPostImage &&
                                in_array(strtolower($adminPostImage->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ $adminPostImage->temporaryUrl() }}" alt="Post image preview"
                                class="rounded-3 border mt-3 d-block" style="max-width: 100%; height: auto;"/>
                        @elseif ($editingPostImagePath)
                            <img src="{{ asset('storage/' . $editingPostImagePath) }}" alt="Current post image"
                                class="rounded-3 border mt-3 d-block" style="max-width: 100%; height: auto;"/>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click="{{ $editingPostId ? 'updatePost' : 'createPost' }}"
                        wire:loading.attr="disabled" wire:target="createPost"
                        class="btn btn-primary">{{ $editingPostId ? 'Save' : 'Post' }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
