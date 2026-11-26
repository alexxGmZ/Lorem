<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class StaffAccounts extends Component
{
    public function render()
    {
        return view('livewire.admin.staff-accounts')
            ->title(__('Staff Accounts'))
            ->layout('layouts.admin');
    }
}
