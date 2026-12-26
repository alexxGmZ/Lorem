<?php

namespace App\Livewire\Client;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfileView extends Component
{
    public function render()
    {
        $posts = Auth::user()->posts()->latest()->paginate(10);

        return view('livewire.client.profile-view', [
            'posts' => $posts
        ])
            ->title(__('Client Profile'))
            ->layout('layouts.app');
    }
}
