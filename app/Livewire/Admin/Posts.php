<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Posts extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $clientPostsSearch = '';
    public int $clientPostsPaginationCount = 20;

    public string $adminPostsSearch = '';
    public int $adminPostsPaginationCount = 10;
    public string $adminPostCaption = '';
    public $adminPostImage = null;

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

    public function render()
    {
        $adminSearch = trim($this->adminPostsSearch);
        $clientSearch = trim($this->clientPostsSearch);

        $clientPosts = Post::query()
            ->whereHas('poster.userRole', fn ($query) => $query->where('role', 'Client'))
            ->when($clientSearch !== '', fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('caption', 'ilike', "%{$clientSearch}%")
                    ->orWhereHas('poster', fn ($query) => $query->where('name', 'ilike', "%{$clientSearch}%"))
            ))
            ->latest()
            ->paginate($this->clientPostsPaginationCount, ['*'], 'clientPage');

        $adminPosts = Post::query()
            ->whereHas('poster.userRole', fn ($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->when($adminSearch !== '', fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('caption', 'ilike', "%{$adminSearch}%")
                    ->orWhereHas('poster', fn ($query) => $query->where('name', 'ilike', "%{$adminSearch}%"))
            ))
            ->latest()
            ->paginate($this->adminPostsPaginationCount, ['*'], 'adminPage');

        return view('livewire.admin.posts', [
            'clientPosts' => $clientPosts,
            'adminPosts'  => $adminPosts,
        ])
            ->title(__('Posts'))
            ->layout('layouts.admin');
    }
}
