<?php

namespace App\Livewire\Client;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfileView extends Component
{
    public function mount(): void
    {
        if (Auth::user()?->userRole?->role !== 'Client') {
            abort(403);
        }
    }

    public function render()
    {
        return view('livewire.client.profile-view')
            ->title(__('Client Profile'))
            ->layout('layouts.app');
    }
}
