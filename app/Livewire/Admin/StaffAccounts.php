<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class StaffAccounts extends Component
{
    public object $staffList;

    public function render()
    {
        $this->staffList = User::with('userRole')
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->orderBy('name')
            ->get();

        return view('livewire.admin.staff-accounts')
            ->title(__('Staff Accounts'))
            ->layout('layouts.admin');
    }
}
