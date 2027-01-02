<div>
    <h1 class="fw-bold mb-3">My Posts</h1>

    <button type="button" wire:click="resetPostForm" data-bs-toggle="modal" data-bs-target="#postCreateEditModal"
        class="btn btn-outline-success btn-sm rounded rounded-pill mb-4">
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
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div>
                                            <span title="{{ $post->created_at->format('M d, Y H:i') }}"
                                                class="text-secondary">
                                                <i class="bi bi-clock"></i>
                                                {{ $post->created_at->format('M d, Y H:i') }}
                                            </span>
                                            @if ($post->created_at != $post->updated_at)
                                                <br />
                                                <span title="{{ $post->updated_at->format('M d, Y H:i') }}"
                                                    class="text-secondary">
                                                    <i class="bi bi-pencil"></i>
                                                    {{ $post->updated_at->format('M d, Y H:i') }}
                                                </span>
                                            @endif
                                        </div>
                                        <button type="button" wire:click="loadEditPost({{ $post->id }})"
                                            title="Edit post"
                                            class="btn btn-sm btn-outline-secondary rounded-pill flex-shrink-0">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </button>
                                    </div>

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
                                                        <i class="bi bi-graph-up me-2" aria-hidden="true"></i>Analytics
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

    <div id="postCreateEditModal" wire:ignore.self
        x-on:post-saved.window="bootstrap.Modal.getOrCreateInstance($el).hide()"
        x-on:open-client-post-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()" class="modal fade">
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
                        <div class="rounded-3 border @error('postCaption') border-danger @enderror">
                            <div id="postCaptionToolbar" class="d-flex gap-1 border-bottom p-1">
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
                            <div id="postCaption" wire:ignore x-data="quillEditor" data-property="postCaption"
                                data-toolbar="postCaptionToolbar" data-placeholder="Write a caption…"
                                x-on:open-client-post-modal.window="setContent($wire.postCaption)"
                                x-on:post-form-reset.window="clear()" aria-label="Caption" style="min-height: 8rem"
                                class="border-0"></div>
                        </div>
                        @error('postCaption')
                            <div class="invalid-feedback d-block" id="postCaption-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="postImage" class="fw-bold">Image</label>
                        <input id="postImage" name="postImage" wire:model="postImage" type="file"
                            x-on:post-form-reset.window="$el.value = ''" accept="image/jpeg,image/png,image/webp"
                            class="form-control border border-2 @error('postImage') is-invalid @enderror"
                            @error('postImage') aria-invalid="true" aria-describedby="postImage-error" @enderror>
                        @error('postImage')
                            <div class="invalid-feedback d-block" id="postImage-error">{{ $message }}</div>
                        @enderror
                        @if ($postImage && in_array(strtolower($postImage->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ $postImage->temporaryUrl() }}" alt="Post image preview"
                                class="rounded-3 border mt-3 d-block" style="max-width: 100%; height: auto;" />
                        @elseif ($editingPostImagePath)
                            <img src="{{ asset('storage/' . $editingPostImagePath) }}" alt="Current post image"
                                class="rounded-3 border mt-3 d-block" style="max-width: 100%; height: auto;" />
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click="{{ $editingPostId ? 'updatePost' : 'createPost' }}"
                        wire:loading.attr="disabled" wire:target="{{ $editingPostId ? 'updatePost' : 'createPost' }}"
                        class="btn btn-primary">{{ $editingPostId ? 'Save' : 'Post' }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
