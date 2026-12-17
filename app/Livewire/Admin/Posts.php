<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class Posts extends Component
{
    use WithPagination;

    public int $clientPostsPaginationCount = 20;
    public int $adminPostsPaginationCount = 10;

    public function render()
    {
        $clientPosts = Post::query()
            ->whereHas('poster.userRole', fn ($query) => $query->where('role', 'Client'))
            ->latest()
            ->paginate($this->clientPostsPaginationCount);
        $adminPosts = Post::query()
            ->whereHas('poster.userRole', fn ($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->latest()
            ->paginate($this->adminPostsPaginationCount);

        return view('livewire.admin.posts', [
            'clientPosts' => $clientPosts,
            'adminPosts'  => $adminPosts,
        ])
            ->title(__('Posts'))
            ->layout('layouts.admin');
    }
}
