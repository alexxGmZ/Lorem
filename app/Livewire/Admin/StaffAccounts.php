<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Validation\Rule;
use Livewire\Component;

class StaffAccounts extends Component
{
    // Staff table rows and role options for the add staff form.
    public object $roleList;
    public object $staffList;

    // Add staff form fields, validated in addStaff().
    public string $staffName = '';
    public string $staffEmail = '';
    public string $staffTemporaryPassword = '';
    public ?int $staffRole = null;

    public function mount()
    {
        $this->roleList = UserRole::where('role', '!=', 'Client')
            ->orderBy('id')
            ->get();
    }

    public function render()
    {
        $this->staffList = User::with(['userRole', 'latestLogin'])
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->orderBy('name')
            ->get();

        return view('livewire.admin.staff-accounts')
            ->title(__('Staff Accounts'))
            ->layout('layouts.admin');
    }

    /**
     * Validate the add staff form.
     *
     * The email domain must resolve (DNS), and the role must be an existing
     * Admin or Staff role so a Client account cannot be created here.
     */
    public function addStaff()
    {
        $this->staffName = trim($this->staffName);
        $this->staffEmail = trim($this->staffEmail);

        $this->validate([
            'staffName' => ['required', 'string', 'max:255'],
            'staffEmail' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'staffTemporaryPassword' => ['required', 'string', 'max:255'],
            'staffRole' => [
                'required',
                'integer',
                Rule::exists('user_roles', 'id')->whereIn('role', ['Admin', 'Staff']),
            ],
        ]);

        User::create([
            'name' => $this->staffName,
            'email' => $this->staffEmail,
            'password' => $this->staffTemporaryPassword,
            'role_id' => $this->staffRole,
        ]);

        $this->reset([
            'staffName',
            'staffEmail',
            'staffTemporaryPassword',
            'staffRole',
        ]);

        $this->resetValidation();

        $this->dispatch('staff-created');

        flash()->success('Staff account created.');
    }
}
