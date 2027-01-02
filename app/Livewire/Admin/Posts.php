<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use App\Models\PostVote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Mews\Purifier\Facades\Purifier;

class Posts extends Component
{
    use WithFileUploads;
    use WithPagination;

    // Client posts table search bar and rows per page.
    public string $clientPostsSearch = '';
    public int $clientPostsPaginationCount = 20;

    // Admin posts table search bar and rows per page.
    public string $adminPostsSearch = '';
    public int $adminPostsPaginationCount = 10;

    // Admin post form fields, validated in validateAdminPost().
    public string $adminPostCaption = '';
    public $adminPostImage = null;

    // ID of the post being edited; null while creating.
    public ?int $editingPostId = null;

    // Current post image path loaded into the edit form.
    public ?string $editingPostImagePath = null;

    public int $postMetricsDays = 14;

    public function render()
    {
        $adminSearch = trim($this->adminPostsSearch);
        $clientSearch = trim($this->clientPostsSearch);

        $clientPosts = Post::query()
            ->withCount([
                'votes as upvotes_count'   => fn(Builder $query) => $query->where('value', PostVote::UPVOTE),
                'votes as downvotes_count' => fn(Builder $query) => $query->where('value', PostVote::DOWNVOTE),
            ])
            ->whereHas('poster.userRole', fn($query) => $query->where('role', 'Client'))
            ->when($clientSearch !== '', fn($query) => $query->where(
                fn($query) => $query
                    ->where('caption', 'ilike', "%{$clientSearch}%")
                    ->orWhereHas('poster', fn($query) => $query->where('name', 'ilike', "%{$clientSearch}%"))
            ))
            ->latest()
            ->paginate($this->clientPostsPaginationCount, ['*'], 'clientPage');

        $adminPosts = Post::query()
            ->withCount([
                'votes as upvotes_count'   => fn(Builder $query) => $query->where('value', PostVote::UPVOTE),
                'votes as downvotes_count' => fn(Builder $query) => $query->where('value', PostVote::DOWNVOTE),
            ])
            ->whereHas('poster.userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->when($adminSearch !== '', fn($query) => $query->where(
                fn($query) => $query
                    ->where('caption', 'ilike', "%{$adminSearch}%")
                    ->orWhereHas('poster', fn($query) => $query->where('name', 'ilike', "%{$adminSearch}%"))
            ))
            ->latest()
            ->paginate($this->adminPostsPaginationCount, ['*'], 'adminPage');

        return view('livewire.admin.posts', [
            'clientPosts'      => $clientPosts,
            'adminPosts'       => $adminPosts,
            'postMetricsChart' => $this->postMetricsChart(),
        ])
            ->title(__('Posts'))
            ->layout('layouts.admin');
    }

    /**
     * Return to the first page when the admin post search term changes.
     */
    public function updatedAdminPostsSearch(): void
    {
        $this->resetPage('adminPage');
    }

    /**
     * Return to the first page when the client post search term changes.
     */
    public function updatedClientPostsSearch(): void
    {
        $this->resetPage('clientPage');
    }

    /**
     * Push fresh chart data to the browser when the post metrics day range changes.
     */
    public function updatedPostMetricsDays(): void
    {
        $this->dispatch('post-metrics-chart-updated', chart: $this->postMetricsChart());
    }

    /**
     * Build the daily posts and unique posters chart data for the selected range.
     *
     * @return array{labels: array<int, string>, datasets: array<int, array<string, mixed>>}
     */
    public function postMetricsChart(): array
    {
        $start = now()->subDays($this->postMetricsDays - 1)->startOfDay();

        $counts = Post::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as posts, COUNT(DISTINCT poster_id) as posters')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy(fn($row) => (string) $row->day);

        $labels = [];
        $posts = [];
        $posters = [];

        foreach (range($this->postMetricsDays - 1, 0) as $daysAgo) {
            $date = now()->subDays($daysAgo);
            $row  = $counts->get($date->toDateString());

            $labels[]  = $date->format('M j');
            $posts[]   = (int) ($row->posts ?? 0);
            $posters[] = (int) ($row->posters ?? 0);
        }

        return [
            'labels'   => $labels,
            'datasets' => [
                [
                    'label'           => 'Posts',
                    'data'            => $posts,
                    'borderColor'     => '#0d6efd',
                    'backgroundColor' => '#0d6efd',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
                [
                    'label'           => 'Posters',
                    'data'            => $posters,
                    'borderColor'     => '#198754',
                    'backgroundColor' => '#198754',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
            ],
        ];
    }

    /**
     * Validate and create an admin post from the modal form.
     */
    public function createPost(): void
    {
        $this->validateAdminPost();

        $post = Post::create([
            'poster_id' => auth()->id(),
            'caption'   => $this->adminPostCaption,
        ]);

        if ($this->adminPostImage) {
            $filename = hash('sha256', Str::uuid()->toString() . microtime(true)) . '.' . $this->adminPostImage->extension();
            $path     = $this->adminPostImage->storeAs("posts/{$post->id}", $filename, 'public');

            $post->update(['image' => $path]);
        }

        $this->resetPostForm();

        $this->dispatch('post-saved');

        flash()->success('Post created.');
    }

    /**
     * Load an admin or staff post into the modal for editing and open it.
     *
     * @param  int  $postId
     */
    public function loadEditPost(int $postId): void
    {
        $post = Post::query()
            ->whereHas('poster.userRole', fn($q) => $q->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($postId);

        $this->editingPostId        = $post->id;
        $this->editingPostImagePath = $post->image;
        $this->adminPostCaption     = $post->caption ?? '';
        $this->adminPostImage       = null;

        $this->resetValidation();

        $this->dispatch('open-admin-post-modal');
    }

    /**
     * Validate and update the admin post currently being edited.
     */
    public function updatePost(): void
    {
        $this->validateAdminPost();

        $post = Post::query()
            ->whereHas('poster.userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($this->editingPostId);

        $attributes = [
            'caption' => $this->adminPostCaption,
        ];

        if ($this->adminPostImage) {
            $filename = hash('sha256', Str::uuid()->toString() . microtime(true)) . '.' . $this->adminPostImage->extension();
            $attributes['image'] = $this->adminPostImage->storeAs("posts/{$post->id}", $filename, 'public');
        }

        $post->update($attributes);

        $this->resetPostForm();

        $this->dispatch('post-saved');

        flash()->success('Post updated.');
    }

    /**
     * Sanitize and validate the shared admin post form fields.
     */
    protected function validateAdminPost(): void
    {
        $this->adminPostCaption = trim(Purifier::clean($this->adminPostCaption, 'posts'));

        $this->validate([
            'adminPostCaption' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $text = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $text = preg_replace('/[\s\x{00A0}]+/u', ' ', $text);

                    if (trim($text) === '') {
                        $fail('The caption field is required.');
                    }
                },
            ],
            'adminPostImage'   => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);
    }

    /**
     * Clear the create post form and switch the modal back to create mode.
     */
    public function resetPostForm(): void
    {
        $this->reset([
            'adminPostCaption',
            'adminPostImage',
            'editingPostId',
            'editingPostImagePath'
        ]);

        $this->resetValidation();

        $this->dispatch('post-form-reset');
    }
}
