<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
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
     * Append the next batch of posts to the feed.
     */
    public function loadMore(): void
    {
        if (! $this->hasMore) {
            return;
        }

        $posts = Post::query()
            ->with('poster')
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
}
