<div class="bg-body-tertiary pb-5">
    <div class="py-4">
        <div class="row justify-content-center g-3">
            @forelse ($posts as $post)
                <div wire:key="post-{{ $post->id }}" class="col-12">
                    <div class="card overflow-hidden shadow rounded-4 border border-0 mx-auto" style="max-width: 50rem;">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-3">
                                @if ($post->poster->profile_pic)
                                    <img src="{{ asset('storage/' . $post->poster->profile_pic) }}" alt=""
                                        width="38" height="38"
                                        class="rounded-circle object-fit-cover flex-shrink-0" />
                                @else
                                    <i class="bi bi-person-circle flex-shrink-0" aria-hidden="true"
                                        style="font-size: 38px; line-height: 1;"></i>
                                @endif
                                <span class="fw-bold"> {{ $post->poster->name }} </span>
                                @if (in_array($post->poster->userRole?->role, ['Admin', 'Staff'], true))
                                    <span class="badge rounded-pill text-bg-warning">
                                        Administrator
                                    </span>
                                @endif
                                <span title="Posted {{ $post->created_at->format('M d, Y H:i') }}"
                                    class="text-secondary">
                                    <i class="bi bi-clock"></i>
                                    {{ $post->created_at->diffForHumans() }}
                                </span>
                                @if ($post->created_at != $post->updated_at)
                                    <span title="Edited {{ $post->updated_at->format('M d, Y H:i') }}"
                                        class="text-secondary">
                                        <i class="bi bi-pencil"></i>
                                        {{ $post->updated_at->diffForHumans() }}
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 mb-0" style="white-space: pre-line;">
                                {!! $post->caption !!}
                            </p>

                        </div>
                        @if ($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt=""
                                class="d-block w-100 border" />
                        @endif
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <div class="d-flex">
                                <button type="button" wire:click="upvotePost({{ $post->id }})"
                                    aria-pressed="{{ $post->upvoted_by_me ? 'true' : 'false' }}"
                                    class="btn btn-sm rounded-4">
                                    <span class="text-primary"> {{ $post->upvotes_count }}
                                        <i class="bi {{ $post->upvoted_by_me ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' }}"
                                            aria-hidden="true"></i>
                                        <span class="visually-hidden">likes</span>
                                    </span>
                                </button>
                                <button type="button" wire:click="downvotePost({{ $post->id }})"
                                    aria-pressed="{{ $post->downvoted_by_me ? 'true' : 'false' }}"
                                    class="btn btn-sm rounded-4">
                                    <span class="text-danger"> {{ $post->downvotes_count }}
                                        <i class="bi {{ $post->downvoted_by_me ? 'bi-hand-thumbs-down-fill' : 'bi-hand-thumbs-down' }}"
                                            aria-hidden="true"></i>
                                        <span class="visually-hidden">dislikes</span>
                                    </span>
                                </button>
                                <button class="btn btn-sm rounded-4">
                                    <span class="text-secondary"> 0
                                        <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                        <span class="visually-hidden">comments</span>
                                    </span>
                                </button>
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
                                                <i class="bi bi-bookmark me-2" aria-hidden="true"></i>
                                                Save
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button" class="btn btn-sm dropdown-item text-danger">
                                                <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>
                                                Report this post
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    No posts yet.
                </div>
            @endforelse
        </div>

        @if ($hasMore)
            <div wire:intersect="loadMore" aria-live="polite" class="d-flex justify-content-center py-4">
                <span wire:loading wire:target="loadMore" class="spinner-border text-secondary" role="status"
                    aria-hidden="true"></span>
                <span wire:loading wire:target="loadMore" class="visually-hidden">Loading more posts…</span>
            </div>
        @endif
    </div>
</div>
