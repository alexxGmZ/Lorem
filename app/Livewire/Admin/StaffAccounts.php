<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class StaffAccounts extends Component
{
    public object $staffList;

    public function render()
    {
        $this->staffList = User::with(['userRole', 'latestLogin'])
            ->whereHas('userRole', fn ($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->orderBy('name')
            ->get();

        return view('livewire.admin.staff-accounts')
            ->title(__('Staff Accounts'))
            ->layout('layouts.admin');
    }
}
