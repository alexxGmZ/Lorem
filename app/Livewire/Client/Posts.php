<?php

namespace App\Livewire\Client;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Posts extends Component
{
    public function mount(): void
    {
        if (Auth::user()?->userRole?->role !== 'Client') {
            abort(403);
        }
    }

    public function render()
    {
        $posts = Auth::user()->posts()->latest()->paginate(10);

        return view('livewire.client.posts', [
            'posts' => $posts
        ])
            ->title(__('My Posts'))
            ->layout('layouts.app');
    }
}
