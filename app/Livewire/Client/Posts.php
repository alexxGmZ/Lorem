<?php

namespace App\Livewire\Client;

use App\Models\Post;
use App\Models\PostVote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;

class Posts extends Component
{
    use WithFileUploads;

    public ?int $editingPostId = null;

    public string $postCaption = '';
    public $postImage = null;
    public ?string $editingPostImagePath = null;

    public function render()
    {
        $posts = Auth::user()->posts()
            ->withCount([
                'votes as upvotes_count'   => fn(Builder $query) => $query->where('value', PostVote::UPVOTE),
                'votes as downvotes_count' => fn(Builder $query) => $query->where('value', PostVote::DOWNVOTE),
            ])
            ->latest()
            ->paginate(10);

        return view('livewire.client.posts', [
            'posts' => $posts
        ])
            ->title(__('My Posts'))
            ->layout('layouts.app');
    }

    /**
     * Load one of the authenticated client's posts into the edit modal.
     */
    public function loadEditPost(int $postId): void
    {
        $post = Auth::user()->posts()->findOrFail($postId);

        $this->editingPostId        = $post->id;
        $this->editingPostImagePath = $post->image;
        $this->postCaption          = $post->caption ?? '';
        $this->postImage            = null;

        $this->resetValidation();

        $this->dispatch('open-client-post-modal');
    }

    /**
     * Validate and create a client post from the modal form.
     */
    public function createPost(): void
    {
        $this->validateClientPost();

        $post = Post::create([
            'poster_id' => Auth::id(),
            'caption'   => $this->postCaption,
        ]);

        if ($this->postImage) {
            $filename = hash('sha256', Str::uuid()->toString() . microtime(true)) . '.' . $this->postImage->extension();
            $path     = $this->postImage->storeAs("posts/{$post->id}", $filename, 'public');

            $post->update(['image' => $path]);
        }

        $this->resetPostForm();

        $this->dispatch('post-saved');

        flash()->success('Post created.');
    }

    /**
     * Validate and update the client post currently being edited.
     */
    public function updatePost(): void
    {
        $this->validateClientPost();

        $post = Auth::user()->posts()->findOrFail($this->editingPostId);

        $attributes = [
            'caption' => $this->postCaption,
        ];

        if ($this->postImage) {
            $filename = hash('sha256', Str::uuid()->toString() . microtime(true)) . '.' . $this->postImage->extension();
            $attributes['image'] = $this->postImage->storeAs("posts/{$post->id}", $filename, 'public');
        }

        $post->update($attributes);

        $this->resetPostForm();

        $this->dispatch('post-saved');

        flash()->success('Post updated.');
    }

    /**
     * Sanitize and validate the client post form fields.
     */
    protected function validateClientPost(): void
    {
        $this->postCaption = trim(Purifier::clean($this->postCaption, 'posts'));

        $this->validate([
            'postCaption' => [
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
            'postImage'   => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);
    }

    /**
     * Clear the create/edit post form and switch the modal back to create mode.
     */
    public function resetPostForm(): void
    {
        $this->reset([
            'postCaption',
            'postImage',
            'editingPostId',
            'editingPostImagePath',
        ]);

        $this->resetValidation();

        $this->dispatch('post-form-reset');
    }
}
