<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public int $clientCount = 0;
    public int $staffCount = 0;

    public function mount()
    {
        $this->clientCount = User::where('role_id', 3)->count();
        $this->staffCount = User::where('role_id', 2)->count();
    }

    public function render()
    {
        return view('livewire.admin.dashboard')
            ->title(__('Dashboard'))
            ->layout('layouts.admin');
    }
}
