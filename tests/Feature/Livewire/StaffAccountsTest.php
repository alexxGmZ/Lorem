<?php

use App\Livewire\Admin\StaffAccounts;
use App\Models\User;
use App\Models\UserRole;
use Livewire\Livewire;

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
        ->assertDispatched('staff-created');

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
