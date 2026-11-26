<?php

use App\Models\User;
use App\Models\UserRole;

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
