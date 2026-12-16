<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class Posts extends Component
{
    use WithPagination;

    public int $clientPostsPaginationCount = 20;

    public function render()
    {
        $clientPosts = Post::query()
            ->whereHas('poster.userRole', fn ($query) => $query->where('role', 'Client'))
            ->latest()
            ->paginate($this->clientPostsPaginationCount);

        return view('livewire.admin.posts', [ 'clientPosts' => $clientPosts ])
            ->title(__('Posts'))
            ->layout('layouts.admin');
    }
}
