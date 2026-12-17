<?php

use App\Livewire\Admin\StaffAccounts;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

/**
 * Create the three seeded roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createStaffAccountRoles(): array
{
    return [
        'Admin' => UserRole::create(['role' => 'Admin']),
        'Staff' => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

test('guests are redirected to login from the staff accounts page', function () {
    $this->get(route('admin.staff-accounts'))->assertRedirect(route('login'));
});

test('admin can access the staff accounts page', function () {
    $roles = createStaffAccountRoles();
    $user = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $this->actingAs($user)
        ->get(route('admin.staff-accounts'))
        ->assertOk()
        ->assertSee('Manage Staff Accounts');
});

test('staff cannot access the staff accounts page', function () {
    $roles = createStaffAccountRoles();
    $user = User::factory()->create(['role_id' => $roles['Staff']->id]);

    $this->actingAs($user)
        ->get(route('admin.staff-accounts'))
        ->assertRedirect(route('home'));
});

test('client cannot access the staff accounts page', function () {
    $roles = createStaffAccountRoles();
    $user = User::factory()->create(['role_id' => $roles['Client']->id]);

    $this->actingAs($user)
        ->get(route('admin.staff-accounts'))
        ->assertRedirect(route('home'));
});

test('an admin can add a staff account', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffName', 'Jane Staff')
        ->set('staffEmail', 'jane.staff@gmail.com')
        ->set('staffTemporaryPassword', 'password')
        ->set('staffRole', $roles['Staff']->id)
        ->call('addStaff')
        ->assertHasNoErrors()
        ->assertDispatched('staff-saved');

    $this->assertDatabaseHas('users', [
        'email' => 'jane.staff@gmail.com',
        'role_id' => $roles['Staff']->id,
    ]);
});

test('the add staff form requires every field', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('addStaff')
        ->assertHasErrors([
            'staffName',
            'staffEmail',
            'staffTemporaryPassword',
            'staffRole',
        ]);
});

test('the add staff form rejects an invalid email and role', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffName', 'Jane Staff')
        ->set('staffEmail', 'not-an-email')
        ->set('staffTemporaryPassword', 'password')
        ->set('staffRole', 0)
        ->call('addStaff')
        ->assertHasErrors(['staffEmail', 'staffRole']);
});

test('the add staff form rejects the client role', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffName', 'Jane Staff')
        ->set('staffEmail', 'jane@example.com')
        ->set('staffTemporaryPassword', 'password')
        ->set('staffRole', $roles['Client']->id)
        ->call('addStaff')
        ->assertHasErrors(['staffRole']);
});

test('the staff list can be searched by name or email', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    User::factory()->create([
        'name' => 'Searchable Staff',
        'role_id' => $roles['Staff']->id,
    ]);
    User::factory()->create([
        'name' => 'Other Person',
        'role_id' => $roles['Staff']->id,
    ]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffSearch', 'searchable')
        ->assertSee('Searchable Staff')
        ->assertDontSee('Other Person')
        ->set('staffSearch', '')
        ->assertSee('Other Person');
});

test('the staff list shows a message when no account matches the search', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffSearch', 'nobody-matches-this')
        ->assertSee('No staff accounts found.');
});

test('changing the search term resets the pagination page', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    User::factory()->count(11)->create(['role_id' => $roles['Staff']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->assertSee('pagination pagination-sm')
        ->call('gotoPage', 2)
        ->assertSet('paginators.page', 2)
        ->set('staffSearch', 'a')
        ->assertSet('paginators.page', 1);
});

test('editing a staff account loads it into the form and opens the modal', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create([
        'name' => 'Edit Target',
        'role_id' => $roles['Staff']->id,
    ]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadEditStaff', $staff->id)
        ->assertSet('editingStaffId', $staff->id)
        ->assertSet('staffName', 'Edit Target')
        ->assertSet('staffEmail', $staff->email)
        ->assertSet('staffRole', $roles['Staff']->id)
        ->assertDispatched('open-staff-modal');
});

test('an admin can update a staff account without changing its password', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create([
        'name' => 'Old Name',
        'password' => 'original-password',
        'role_id' => $roles['Staff']->id,
    ]);
    $originalPassword = $staff->password;

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadEditStaff', $staff->id)
        ->set('staffName', 'New Name')
        ->set('staffEmail', 'new.name@gmail.com')
        ->set('staffRole', $roles['Admin']->id)
        ->call('updateStaff')
        ->assertHasNoErrors()
        ->assertDispatched('staff-saved')
        ->assertSet('editingStaffId', null);

    $staff->refresh();

    expect($staff->name)->toBe('New Name')
        ->and($staff->email)->toBe('new.name@gmail.com')
        ->and($staff->role_id)->toBe($roles['Admin']->id)
        ->and($staff->password)->toBe($originalPassword);
});

test('an admin can block and unblock a staff account', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('blockUnblockStaff', $staff->id);

    expect($staff->refresh()->blocked)->toBeTrue();

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('blockUnblockStaff', $staff->id);

    expect($staff->refresh()->blocked)->toBeFalse();
});

test('an admin cannot block their own account', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('blockUnblockStaff', $admin->id);

    expect($admin->refresh()->blocked)->toBeFalse();
});

test('a client account cannot be blocked from the staff list', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('blockUnblockStaff', $client->id)
        ->assertStatus(404);

    expect($client->refresh()->blocked)->toBeFalse();
});

test('loading a staff account for deletion fills the modal and opens it', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create([
        'name'    => 'Delete Me',
        'email'   => 'delete.me@gmail.com',
        'role_id' => $roles['Staff']->id,
    ]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadDeleteStaff', $staff->id)
        ->assertSet('deletingStaffId', $staff->id)
        ->assertSet('deletingStaffName', 'Delete Me')
        ->assertSet('deletingStaffEmail', 'delete.me@gmail.com')
        ->assertSet('deletingStaffRole', 'Staff')
        ->assertDispatched('open-delete-staff-modal');
});

test('an admin can delete a staff account', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadDeleteStaff', $staff->id)
        ->call('deleteStaff')
        ->assertSet('deletingStaffId', null)
        ->assertDispatched('staff-deleted');

    expect(User::find($staff->id))->toBeNull();
});

test('an admin cannot delete their own account', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadDeleteStaff', $admin->id)
        ->call('deleteStaff');

    expect(User::find($admin->id))->not->toBeNull();
});

test('a client account cannot be deleted from the staff list', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadDeleteStaff', $client->id)
        ->assertStatus(404);

    expect(User::find($client->id))->not->toBeNull();
});

test('loading a staff account for a password reset fills the modal and opens it', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create([
        'name'    => 'Reset Me',
        'email'   => 'reset.me@gmail.com',
        'role_id' => $roles['Staff']->id,
    ]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadResetPasswordStaff', $staff->id)
        ->assertSet('resetPasswordStaffId', $staff->id)
        ->assertSet('resetPasswordStaffName', 'Reset Me')
        ->assertSet('resetPasswordStaffEmail', 'reset.me@gmail.com')
        ->assertDispatched('reset-password-modal');
});

test('randomizing a new password generates ten alphanumeric characters', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $component = Livewire::actingAs($admin)->test(StaffAccounts::class);

    $component->call('randomizeNewPassword');

    expect($component->get('staffNewPassword'))
        ->toMatch('/^[A-Za-z0-9]{10}$/');
});

test('an admin can reset a staff account password', function () {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadResetPasswordStaff', $staff->id)
        ->set('staffNewPassword', 'New Pass!23')
        ->call('resetStaffPassword')
        ->assertHasNoErrors()
        ->assertDispatched('staff-password-reset')
        ->assertSet('resetPasswordStaffId', null)
        ->assertSet('staffNewPassword', '');

    expect(Hash::check('New Pass!23', $staff->fresh()->password))->toBeTrue();
});

test('the reset password form requires at least ten characters', function (string $password) {
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadResetPasswordStaff', $staff->id)
        ->set('staffNewPassword', $password)
        ->call('resetStaffPassword')
        ->assertHasErrors('staffNewPassword');

    expect($staff->fresh()->password)->not->toBe($password);
})->with(['short', 'ninechars', '123456789']);

test('an admin can add a staff account with a profile picture', function () {
    Storage::fake('public');
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffName', 'Jane Staff')
        ->set('staffEmail', 'jane.staff@gmail.com')
        ->set('staffTemporaryPassword', 'password')
        ->set('staffRole', $roles['Staff']->id)
        ->set('staffProfilePic', UploadedFile::fake()->image('avatar.png', 512, 512))
        ->call('addStaff')
        ->assertHasNoErrors();

    $staff = User::where('email', 'jane.staff@gmail.com')->firstOrFail();

    expect($staff->profile_pic)->toStartWith("profile-pics/{$staff->id}/")
        ->and($staff->profile_pic)->toEndWith('.png')
        ->and(basename($staff->profile_pic))->toHaveLength(68);

    Storage::disk('public')->assertExists($staff->profile_pic);
});

test('an admin can add a staff account with a webp profile picture', function () {
    Storage::fake('public');
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->set('staffName', 'Jane Staff')
        ->set('staffEmail', 'jane.staff@gmail.com')
        ->set('staffTemporaryPassword', 'password')
        ->set('staffRole', $roles['Staff']->id)
        ->set('staffProfilePic', UploadedFile::fake()->image('avatar.webp', 512, 512))
        ->call('addStaff')
        ->assertHasNoErrors();

    $staff = User::where('email', 'jane.staff@gmail.com')->firstOrFail();

    Storage::disk('public')->assertExists($staff->profile_pic);
});

test('updating a staff profile picture keeps the previous image and logs both paths', function () {
    Storage::fake('public');
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create([
        'role_id' => $roles['Staff']->id,
        'email'   => 'staff.member@gmail.com',
    ]);

    $oldPath = "profile-pics/{$staff->id}/old-hash.png";
    Storage::disk('public')->put($oldPath, 'old-image');
    $staff->update(['profile_pic' => $oldPath]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadEditStaff', $staff->id)
        ->set('staffProfilePic', UploadedFile::fake()->image('new.png', 512, 512))
        ->call('updateStaff')
        ->assertHasNoErrors();

    $staff->refresh();
    $newPath = $staff->profile_pic;

    expect($newPath)->not->toBe($oldPath)
        ->and($newPath)->toStartWith("profile-pics/{$staff->id}/")
        ->and(basename($newPath))->toHaveLength(68);

    Storage::disk('public')->assertExists($oldPath);
    Storage::disk('public')->assertExists($newPath);

    $activity = Activity::query()
        ->where('subject_type', User::class)
        ->where('subject_id', $staff->id)
        ->where('event', 'updated')
        ->latest('id')
        ->firstOrFail();

    expect($activity->properties['old']['profile_pic'])->toBe($oldPath)
        ->and($activity->properties['attributes']['profile_pic'])->toBe($newPath);
});

test('updating a staff account without a new picture keeps the existing profile picture', function () {
    Storage::fake('public');
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create([
        'role_id' => $roles['Staff']->id,
        'email'   => 'staff.member@gmail.com',
    ]);

    $oldPath = "profile-pics/{$staff->id}/existing.png";
    Storage::disk('public')->put($oldPath, 'old-image');
    $staff->update(['profile_pic' => $oldPath]);

    Livewire::actingAs($admin)
        ->test(StaffAccounts::class)
        ->call('loadEditStaff', $staff->id)
        ->set('staffName', 'Renamed Staff')
        ->call('updateStaff')
        ->assertHasNoErrors();

    expect($staff->refresh()->profile_pic)->toBe($oldPath);

    Storage::disk('public')->assertExists($oldPath);
});

test('the profile picture rejects unsupported and oversized files', function () {
    Storage::fake('public');
    $roles = createStaffAccountRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $invalidFiles = [
        UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        UploadedFile::fake()->image('animated.gif', 64, 64),
        UploadedFile::fake()->image('large.png', 64, 64)->size(1025),
    ];

    foreach ($invalidFiles as $file) {
        Livewire::actingAs($admin)
            ->test(StaffAccounts::class)
            ->set('staffName', 'Jane Staff')
            ->set('staffEmail', 'jane.staff@gmail.com')
            ->set('staffTemporaryPassword', 'password')
            ->set('staffRole', $roles['Staff']->id)
            ->set('staffProfilePic', $file)
            ->call('addStaff')
            ->assertHasErrors(['staffProfilePic']);
    }

    expect(User::where('name', 'Jane Staff')->exists())->toBeFalse();

    expect(Storage::disk('public')->allFiles('profile-pics'))->toBeEmpty();
});
