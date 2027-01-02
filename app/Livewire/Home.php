<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\PostVote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Home extends Component
{
    public Collection $posts;

    public int $page = 1;
    public int $perPage = 10;
    public bool $hasMore = true;

    /**
     * Load the first batch of posts for the feed.
     */
    public function mount(): void
    {
        $this->posts = new Collection();
        $this->loadMore();
    }

    /**
     * Reapply vote summaries after Livewire rehydrates the post models.
     */
    public function hydrate(): void
    {
        $postIds = $this->posts->pluck('id')->all();

        if ($postIds === []) {
            return;
        }

        $summaries = $this->withVoteSummary(Post::query()->whereIn('id', $postIds))
            ->get()
            ->keyBy('id');

        foreach ($this->posts as $post) {
            $summary = $summaries->get($post->id);

            if (! $summary) {
                continue;
            }

            $post->setAttribute('upvotes_count', (int) $summary->upvotes_count);
            $post->setAttribute('downvotes_count', (int) $summary->downvotes_count);
            $post->setAttribute('upvoted_by_me', (bool) $summary->upvoted_by_me);
            $post->setAttribute('downvoted_by_me', (bool) $summary->downvoted_by_me);
        }
    }

    /**
     * Append the next batch of posts to the feed.
     */
    public function loadMore(): void
    {
        if (! $this->hasMore) {
            return;
        }

        $posts = $this->withVoteSummary(Post::query()->with('poster'))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->skip(($this->page - 1) * $this->perPage)
            ->take($this->perPage + 1)
            ->get();

        $this->hasMore = $posts->count() > $this->perPage;
        $this->posts   = $this->posts->concat($posts->take($this->perPage));
        $this->page++;
    }

    public function render()
    {
        return view('livewire.home', [
            'posts' => $this->posts,
        ]);
    }

    /**
     * Upvote a post, remove the vote if already upvoted, or switch a downvote.
     */
    public function upvotePost(int $postId): void
    {
        $this->toggleVote($postId, PostVote::UPVOTE);
    }

    /**
     * Downvote a post, remove the vote if already downvoted, or switch an upvote.
     */
    public function downvotePost(int $postId): void
    {
        $this->toggleVote($postId, PostVote::DOWNVOTE);
    }

    /**
     * Toggle the authenticated user's vote on a post and refresh its counts.
     */
    protected function toggleVote(int $postId, int $value): void
    {
        if (! Auth::check()) {
            flash()->info('Login to participate');

            return;
        }

        $post = Post::query()->findOrFail($postId);

        if ($post->poster_id === Auth::id()) {
            flash()->info('Cannot upvote/downvote your own post');

            return;
        }

        $vote = PostVote::query()->firstOrNew([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
        ]);

        if ($vote->exists && $vote->value === $value) {
            $vote->delete();
        } else {
            $vote->value = $value;
            $vote->save();
        }

        $freshPost = $this->withVoteSummary(Post::query()->with('poster'))
            ->findOrFail($post->id);

        $this->posts = $this->posts->map(
            fn (Post $post) => $post->id === $freshPost->id ? $freshPost : $post
        );
    }

    /**
     * Add upvote/downvote counts and the current user's vote flags to posts.
     */
    protected function withVoteSummary(Builder $query): Builder
    {
        $userId = Auth::id() ?? 0;

        return $query
            ->withCount([
                'votes as upvotes_count'   => fn (Builder $query) => $query->where('value', PostVote::UPVOTE),
                'votes as downvotes_count' => fn (Builder $query) => $query->where('value', PostVote::DOWNVOTE),
            ])
            ->withExists([
                'votes as upvoted_by_me'   => fn (Builder $query) => $query->where('user_id', $userId)
                    ->where('value', PostVote::UPVOTE),
                'votes as downvoted_by_me' => fn (Builder $query) => $query->where('user_id', $userId)
                    ->where('value', PostVote::DOWNVOTE),
            ]);
    }
}
