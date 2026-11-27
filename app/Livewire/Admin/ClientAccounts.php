<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class ClientAccounts extends Component
{
    public object $clientList;

    public function render()
    {
        $this->clientList = User::where('role_id', 3)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.client-accounts')
            ->title(__('Client Accounts'))
            ->layout('layouts.admin');
    }
}
