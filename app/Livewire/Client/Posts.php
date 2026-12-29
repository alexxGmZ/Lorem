<?php

namespace App\Livewire\Client;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Posts extends Component
{
    public ?int $editingPostId = null;

    public string $postCaption = '';
    public $postImage = null;
    public ?string $editingPostImagePath = null;

    public function render()
    {
        $posts = Auth::user()->posts()->latest()->paginate(10);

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
