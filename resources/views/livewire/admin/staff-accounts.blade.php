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
                    <caption class="visually-hidden">Staff accounts</caption>
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Created</th>
                            <th scope="col">Last Login</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($staffList as $staff)
                            <tr class="@if ($staff->blocked) table-danger @endif">
                                <th scope="row"> {{ $staff->name }} </th>
                                <td> {{ $staff->email }} </td>
                                <td> {{ $staff->userRole->role }} </td>
                                <td> {{ $staff->created_at }} </td>
                                <td> {{ $staff->latestLogin?->created_at?->diffForHumans() ?? 'Never' }} </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" wire:click="loadEditStaff({{ $staff->id }})"
                                            title="Edit profile" aria-label="Edit {{ $staff->name }}"
                                            class="btn btn-outline-success">
                                            <i class="bi bi-pencil-fill" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" wire:click="loadResetPasswordStaff({{ $staff->id }})"
                                            title="Reset password" aria-label="Reset password for {{ $staff->name }}"
                                            class="btn btn-outline-primary">
                                            <i class="bi bi-unlock-fill" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" wire:click="blockUnblockStaff({{ $staff->id }})"
                                            title="{{ $staff->blocked ? 'Unblock account' : 'Block account' }}"
                                            aria-label="{{ $staff->blocked ? 'Unblock' : 'Block' }} {{ $staff->name }}"
                                            class="btn btn-outline-danger">
                                            <i class="bi bi-ban" aria-hidden="true"></i>
                                        </button>
                                        @if ($staff->blocked)
                                            <button type="button" wire:click="loadDeleteStaff({{ $staff->id }})"
                                                title="Delete account" aria-label="Delete {{ $staff->name }}"
                                                class="btn btn-danger">
                                                <i class="bi bi-trash3-fill" aria-hidden="true"></i>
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
        x-on:staff-saved.window="bootstrap.Modal.getOrCreateInstance($el).hide()" role="dialog" aria-modal="true"
        aria-labelledby="addEditStaffModalTitle" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h2 id="addEditStaffModalTitle" class="modal-title h4 fw-bold">
                        {{ $editingStaffId ? 'Edit Staff' : 'Add Staff' }}
                    </h2>
                </div>
                <div class="modal-body">
                    <div x-data="staffAvatarCropper"
                        data-current-avatar="{{ $editingProfilePicPath ? asset('storage/' . $editingProfilePicPath) : '' }}"
                        x-on:staff-form-reset.window="reset()"
                        x-on:open-staff-modal.window="reset()"
                        x-on:staff-saved.window="reset()"
                        class="mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div wire:ignore class="flex-shrink-0">
                                <img x-show="preview || currentAvatar" x-bind:src="preview || currentAvatar"
                                    width="96" height="96" alt="Profile picture"
                                    class="rounded-circle border object-fit-cover"/>
                                <div x-show="!preview && !currentAvatar"
                                    class="rounded-circle border bg-body-secondary"
                                    style="width: 96px; height: 96px;">
                                    <div class="d-flex align-items-center justify-content-center w-100 h-100">
                                        <i class="bi bi-person-fill fs-1 text-body-secondary" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <label for="staffProfilePic" class="fw-bold">Profile Picture</label>
                                <input id="staffProfilePic" x-ref="fileInput" x-on:change="chooseFile($event)"
                                    type="file" accept="image/jpeg,image/png,image/webp"
                                    class="form-control form-control-sm border border-2 @error('staffProfilePic') is-invalid @enderror"
                                    @error('staffProfilePic') aria-invalid="true" aria-describedby="staffProfilePic-error" @enderror>
                                @error('staffProfilePic')
                                    <div class="invalid-feedback d-block" id="staffProfilePic-error">{{ $message }}</div>
                                @enderror
                                <div x-show="error" x-text="error" class="text-danger small mt-1"></div>
                                <div class="form-text">JPEG, PNG or WebP, up to 1 MB. Zoom and crop to a circle.</div>
                            </div>
                        </div>

                        <div x-show="imageSrc" x-cloak wire:ignore class="mt-3">
                            <div class="staff-avatar-crop position-relative mx-auto mb-2"
                                style="width: 256px; height: 256px;">
                                <img x-ref="cropImage" x-bind:src="imageSrc" alt="Profile picture crop preview"
                                    class="d-block"/>
                                <div class="staff-avatar-crop-mask" aria-hidden="true"></div>
                            </div>
                            <label for="staffProfilePicZoom" class="visually-hidden">Zoom</label>
                            <input id="staffProfilePicZoom" x-ref="zoomRange" type="range" min="0" max="100"
                                value="0" step="1" x-on:input="zoomByPercent($event.target.value)" class="form-range"
                                aria-label="Zoom profile picture">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" x-on:click="apply()" x-bind:disabled="loading"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                    <span x-text="loading ? 'Applying...' : 'Use Photo'">Use Photo</span>
                                </button>
                                <button type="button" x-on:click="cancel()" x-bind:disabled="loading"
                                    class="btn btn-sm btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="staffName" class="fw-bold">Name</label>
                        <input id="staffName" wire:model="staffName" type="text" autocomplete="name"
                            class="form-control border border-2 @error('staffName') is-invalid @enderror"
                            @error('staffName') aria-invalid="true" aria-describedby="staffName-error" @enderror>
                        @error('staffName')
                            <div class="invalid-feedback d-block" id="staffName-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="staffEmail" class="fw-bold">Email</label>
                        <input id="staffEmail" wire:model="staffEmail" type="email" autocomplete="email"
                            class="form-control border border-2 @error('staffEmail') is-invalid @enderror"
                            @error('staffEmail') aria-invalid="true" aria-describedby="staffEmail-error" @enderror>
                        @error('staffEmail')
                            <div class="invalid-feedback d-block" id="staffEmail-error">{{ $message }}</div>
                        @enderror

                    </div>

                    @if (!$editingStaffId)
                        <div class="mb-3">
                            <label for="staffTemporaryPassword" class="fw-bold">Temporary Password</label>
                            <input id="staffTemporaryPassword" wire:model="staffTemporaryPassword" type="text"
                                autocomplete="new-password"
                                class="form-control border border-2 @error('staffTemporaryPassword') is-invalid @enderror"
                                @error('staffTemporaryPassword') aria-invalid="true" aria-describedby="staffTemporaryPassword-error" @enderror>
                            @error('staffTemporaryPassword')
                                <div class="invalid-feedback d-block" id="staffTemporaryPassword-error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="staffRole" class="fw-bold">Role</label>
                        <select id="staffRole" wire:model="staffRole"
                            class="form-select border border-2 @error('staffRole') is-invalid @enderror"
                            @error('staffRole') aria-invalid="true" aria-describedby="staffRole-error" @enderror>
                            <option value="">Select a role</option>
                            @foreach ($roleList as $role)
                                <option value="{{ $role->id }}">{{ $role->role }}</option>
                            @endforeach
                        </select>
                        @error('staffRole')
                            <div class="invalid-feedback d-block" id="staffRole-error">{{ $message }}</div>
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
        x-on:staff-deleted.window="bootstrap.Modal.getOrCreateInstance($el).hide()" role="dialog" aria-modal="true"
        aria-labelledby="deleteStaffModalTitle" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h2 id="deleteStaffModalTitle" class="modal-title h4 fw-bold text-danger">
                        <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                        Delete Staff Account?
                    </h2>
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
        x-on:staff-password-reset.window="bootstrap.Modal.getOrCreateInstance($el).hide()" role="dialog"
        aria-modal="true" aria-labelledby="resetPasswordModalTitle" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded rounded-4">
                <div class="modal-header">
                    <h2 id="resetPasswordModalTitle" class="modal-title h4 fw-bold">
                        Reset Staff Password
                    </h2>
                </div>
                <div class="modal-body">
                    <div class="mb-5">
                        <p> Name: <b>{{ $resetPasswordStaffName }}</b> </p>
                        <p> Email: <b>{{ $resetPasswordStaffEmail }}</b> </p>
                    </div>

                    <label for="newPassword" class="fw-bold">New Password</label>
                    <div class="input-group">
                        <input id="newPassword" wire:model="staffNewPassword" type="text" autocomplete="new-password"
                            class="form-control border border-2 text-center @error('staffNewPassword') is-invalid @enderror"
                            @error('staffNewPassword') aria-invalid="true" aria-describedby="staffNewPassword-error" @enderror>
                        <button type="button" wire:click="randomizeNewPassword" aria-label="Generate random password"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-dice-5" aria-hidden="true"></i>
                        </button>
                        @error('staffNewPassword')
                            <div class="invalid-feedback d-block" id="staffNewPassword-error">{{ $message }}</div>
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
