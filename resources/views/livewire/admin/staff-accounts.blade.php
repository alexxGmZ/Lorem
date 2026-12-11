<div>
    <h1 class="fw-bold">Manage Staff Accounts</h1>

    <div class="card border border-0 shadow rounded rounded-4 mt-4 p-3">
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between">
                <div class="position-relative">
                    <i class="bi bi-search text-primary position-absolute top-50 end-0 translate-middle-y me-2"></i>
                    <input type="search" wire:model.live.debounce.300ms="staffSearch" placeholder="Search..."
                        aria-label="Search staff" class="border border-primary ps-2 pe-4 rounded rounded-pill">
                </div>

                <button type="button" wire:click="resetStaffForm" data-bs-toggle="modal"
                    data-bs-target="#addEditStaffModal" class="btn btn-outline-success btn-sm rounded rounded-pill">
                    <i class="bi bi-plus-lg"></i>
                    <b>Add Staff</b>
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Last Login</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($staffList as $staff)
                            <tr class="@if ($staff->blocked) table-danger @endif">
                                <td> {{ $staff->name }} </td>
                                <td> {{ $staff->email }} </td>
                                <td> {{ $staff->userRole->role }} </td>
                                <td> {{ $staff->created_at }} </td>
                                <td> {{ $staff->latestLogin?->created_at?->diffForHumans() ?? 'Never' }} </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" wire:click="loadEditStaff({{ $staff->id }})"
                                            title="Edit profile" class="btn btn-outline-success">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button type="button" wire:click="loadResetPasswordStaff({{ $staff->id }})"
                                            title="Reset password" class="btn btn-outline-primary">
                                            <i class="bi bi-unlock-fill"></i>
                                        </button>
                                        <button type="button" wire:click="blockUnblockStaff({{ $staff->id }})"
                                            title="{{ $staff->blocked ? 'Unblock account' : 'Block account' }}"
                                            class="btn btn-outline-danger">
                                            <i class="bi bi-ban"></i>
                                        </button>
                                        @if ($staff->blocked)
                                            <button type="button" wire:click="loadDeleteStaff({{ $staff->id }})"
                                                title="Delete account" class="btn btn-danger">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No staff accounts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $staffList->links() }}
            </div>
        </div>
    </div>

    <div id="addEditStaffModal" wire:ignore.self
        x-on:open-staff-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()"
        x-on:staff-saved.window="bootstrap.Modal.getOrCreateInstance($el).hide()" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h3 class="fw-bold">{{ $editingStaffId ? 'Edit Staff' : 'Add Staff' }}</h3>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="staffName" class="fw-bold">Name</label>
                        <input id="staffName" wire:model="staffName" type="text"
                            class="form-control border border-2 @error('staffName') is-invalid @enderror">
                        @error('staffName')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="staffEmail" class="fw-bold">Email</label>
                        <input id="staffEmail" wire:model="staffEmail" type="text"
                            class="form-control border border-2 @error('staffEmail') is-invalid @enderror">
                        @error('staffEmail')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                    </div>

                    @if (!$editingStaffId)
                        <div class="mb-3">
                            <label for="staffTemporaryPassword" class="fw-bold">Temporary Password</label>
                            <input id="staffTemporaryPassword" wire:model="staffTemporaryPassword" type="text"
                                class="form-control border border-2 @error('staffTemporaryPassword') is-invalid @enderror">
                            @error('staffTemporaryPassword')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="staffRole" class="fw-bold">Role</label>
                        <select id="staffRole" wire:model="staffRole"
                            class="form-select border border-2 @error('staffRole') is-invalid @enderror">
                            <option value="">Select a role</option>
                            @foreach ($roleList as $role)
                                <option value="{{ $role->id }}">{{ $role->role }}</option>
                            @endforeach
                        </select>
                        @error('staffRole')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click="{{ $editingStaffId ? 'updateStaff' : 'addStaff' }}"
                        class="btn btn-primary">{{ $editingStaffId ? 'Save' : 'Add' }}</button>
                </div>
            </div>
        </div>
    </div>

    <div id="deleteStaffModal" wire:ignore.self
        x-on:open-delete-staff-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()"
        x-on:staff-deleted.window="bootstrap.Modal.getOrCreateInstance($el).hide()" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h3 class="fw-bold text-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        Delete Staff Account?
                    </h3>
                </div>
                <div class="modal-body">
                    <div class="mb-5">
                        <p> Name: <b>{{ $deletingStaffName }}</b> </p>
                        <p> Email: <b>{{ $deletingStaffEmail }}</b> </p>
                        <p> Role: <b>{{ $deletingStaffRole }}</b> </p>
                    </div>

                    <p>
                        <b class="text-danger">WARNING!!!</b>
                        This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click="deleteStaff" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div id="resetPasswordModal" wire:ignore.self
        x-on:reset-password-modal.window="bootstrap.Modal.getOrCreateInstance($el).show()"
        x-on:staff-password-reset.window="bootstrap.Modal.getOrCreateInstance($el).hide()" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h3 class="fw-bold">
                        Reset Staff Password
                    </h3>
                </div>
                <div class="modal-body">
                    <div class="mb-5">
                        <p> Name: <b>{{ $resetPasswordStaffName }}</b> </p>
                        <p> Email: <b>{{ $resetPasswordStaffEmail }}</b> </p>
                    </div>

                    <label for="newPassword" class="fw-bold">New Password</label>
                    <div class="input-group">
                        <input id="newPassword" wire:model="staffNewPassword" type="text"
                            class="form-control border border-2 text-center @error('staffNewPassword') is-invalid @enderror">
                        <button type="button" wire:click="randomizeNewPassword" class="btn btn-outline-secondary">
                            <i class="bi bi-dice-5"></i>
                        </button>
                        @error('staffNewPassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click="resetStaffPassword" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
