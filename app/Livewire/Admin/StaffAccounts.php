<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class StaffAccounts extends Component
{
    use WithPagination;

    // Staff table rows and role options for the add staff form.
    public object $roleList;

    // Add staff form fields, validated in addStaff().
    public string $staffName = '';
    public string $staffEmail = '';
    public string $staffTemporaryPassword = '';
    public ?int $staffRole = null;

    // Staff account shown in the delete confirmation modal.
    public ?int $deletingStaffId = null;
    public string $deletingStaffName = '';
    public string $deletingStaffEmail = '';
    public string $deletingStaffRole = '';

    // Staff account and new password shown in the reset password modal.
    public ?int $resetPasswordStaffId = null;
    public string $resetPasswordStaffName = '';
    public string $resetPasswordStaffEmail = '';
    public string $staffNewPassword = '';

    // ID of the staff account being edited; null while adding.
    public ?int $editingStaffId = null;

    // Staff table search bar
    public string $staffSearch = '';

    public function mount()
    {
        $this->roleList = UserRole::where('role', '!=', 'Client')
            ->orderBy('id')
            ->get();
    }

    public function render()
    {
        $search = trim($this->staffSearch);

        $staffList = User::with(['userRole', 'latestLogin'])
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->when($search !== '', fn($query) => $query->where(
                fn($query) => $query
                    ->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%")
            ))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.staff-accounts', ['staffList' => $staffList])
            ->title(__('Staff Accounts'))
            ->layout('layouts.admin');
    }

    /**
     * Return to the first page when the search term changes.
     */
    public function updatedStaffSearch(): void
    {
        $this->resetPage();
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
            'staffName'              => ['required', 'string', 'max:255'],
            'staffEmail'             => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'staffTemporaryPassword' => ['required', 'string', 'max:255'],
            'staffRole'              => [
                'required',
                'integer',
                Rule::exists('user_roles', 'id')->whereIn('role', ['Admin', 'Staff']),
            ],
        ]);

        User::create([
            'name'     => $this->staffName,
            'email'    => $this->staffEmail,
            'password' => $this->staffTemporaryPassword,
            'role_id'  => $this->staffRole,
        ]);

        $this->resetStaffForm();

        $this->dispatch('staff-saved');

        flash()->success('Staff account created.');
    }

    /**
     * Load a staff account into the modal for editing and open it.
     */
    public function loadEditStaff(int $staffId): void
    {
        $staff = User::query()
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($staffId);

        $this->editingStaffId = $staff->id;
        $this->staffName      = $staff->name;
        $this->staffEmail     = $staff->email;
        $this->staffRole      = $staff->role_id;

        $this->resetValidation();

        $this->dispatch('open-staff-modal');
    }

    /**
     * Validate and save the staff account currently being edited.
     *
     * The password is left untouched; the email uniqueness check ignores
     * the account being edited.
     */
    public function updateStaff(): void
    {
        $this->staffName  = trim($this->staffName);
        $this->staffEmail = trim($this->staffEmail);

        $this->validate([
            'staffName'  => ['required', 'string', 'max:255'],
            'staffEmail' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->editingStaffId),
            ],
            'staffRole'  => [
                'required',
                'integer',
                Rule::exists('user_roles', 'id')->whereIn('role', ['Admin', 'Staff']),
            ],
        ]);

        User::findOrFail($this->editingStaffId)->update([
            'name'    => $this->staffName,
            'email'   => $this->staffEmail,
            'role_id' => $this->staffRole,
        ]);

        $this->resetStaffForm();

        $this->dispatch('staff-saved');

        flash()->success('Staff account updated.');
    }

    /**
     * Load a staff account into the reset password modal and open it.
     *
     * Only Admin and Staff accounts can be loaded, and the name and email are
     * shown in the modal before a new password is saved.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function loadResetPasswordStaff(int $staffId): void
    {
        $staff = User::with('userRole')
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($staffId);

        $this->resetPasswordStaffId    = $staff->id;
        $this->resetPasswordStaffName  = $staff->name;
        $this->resetPasswordStaffEmail = $staff->email;
        $this->staffNewPassword        = '';

        $this->dispatch('reset-password-modal');
    }

    /**
     * Fill the reset password field with a random 10-character alphanumeric password.
     */
    public function randomizeNewPassword(): void
    {
        $this->staffNewPassword = Str::random(10);
    }

    /**
     * Save the new password for the staff account in the reset password modal.
     *
     * The password must be at least 10 characters; the User model's
     * password cast hashes it before saving.
     */
    public function resetStaffPassword(): void
    {
        $this->staffNewPassword = trim($this->staffNewPassword);

        $this->validate([
            'staffNewPassword' => ['required', 'string', 'min:10'],
        ]);

        $staff = User::query()
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($this->resetPasswordStaffId);

        $staff->update(['password' => $this->staffNewPassword]);

        $this->dispatch('staff-password-reset');

        flash()->success("Password for {$this->resetPasswordStaffName} reset to {$this->staffNewPassword}.");

        $this->resetPasswordStaffId    = null;
        $this->resetPasswordStaffName  = '';
        $this->resetPasswordStaffEmail = '';
        $this->staffNewPassword        = '';

        $this->resetValidation();
    }

    /**
     * Toggle the blocked flag on a staff account.
     *
     * Only Admin and Staff accounts shown in the table can be toggled, and
     * the signed-in user cannot block their own account.
     */
    public function blockUnblockStaff(int $staffId): void
    {
        $staff = User::query()
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($staffId);

        if ($staff->is(auth()->user())) {
            flash()->error('You cannot block your own account.');

            return;
        }

        $staff->update(['blocked' => ! $staff->blocked]);

        if ($staff->blocked) {
            flash()->warning("{$staff->name} has been blocked.");
        } else {
            flash()->success("{$staff->name} has been unblocked.");
        }
    }

    /**
     * Load a staff account into the delete confirmation modal.
     *
     * Only Admin and Staff accounts can be loaded, and the role name is
     * eager-loaded so the view does not trigger an extra query.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function loadDeleteStaff(int $staffId): void
    {
        $staff = User::with('userRole')
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($staffId);

        $this->deletingStaffId    = $staff->id;
        $this->deletingStaffName  = $staff->name;
        $this->deletingStaffEmail = $staff->email;
        $this->deletingStaffRole  = $staff->userRole->role;

        $this->dispatch('open-delete-staff-modal');
    }

    /**
     * Permanently delete the staff account confirmed in the delete modal.
     *
     * Only Admin and Staff accounts can be deleted, and the signed-in user
     * cannot delete their own account.
     */
    public function deleteStaff(): void
    {
        $staff = User::query()
            ->whereHas('userRole', fn($query) => $query->whereIn('role', ['Admin', 'Staff']))
            ->findOrFail($this->deletingStaffId);

        if ($staff->is(auth()->user())) {
            flash()->error('You cannot delete your own account.');

            return;
        }

        $staff->delete();

        $this->dispatch('staff-deleted');

        flash()->warning("{$this->deletingStaffName} has been deleted.");

        $this->deletingStaffId    = null;
        $this->deletingStaffName  = '';
        $this->deletingStaffEmail = '';
        $this->deletingStaffRole  = '';
    }

    /**
     * Clear the form and switch the modal back to add mode.
     */
    public function resetStaffForm(): void
    {
        $this->editingStaffId = null;

        $this->reset([
            'staffName',
            'staffEmail',
            'staffTemporaryPassword',
            'staffRole',
        ]);

        $this->resetValidation();
    }
}
