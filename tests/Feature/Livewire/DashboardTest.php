<?php

use App\Models\User;
use App\Models\UserRole;

/**
 * Create the three seeded roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createDashboardRoles(): array
{
    return [
        'Admin' => UserRole::create(['role' => 'Admin']),
        'Staff' => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

test('guests are redirected to login from the admin dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('admin can access the admin dashboard', function () {
    $roles = createDashboardRoles();
    $user = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard');
});

test('staff can access the admin dashboard', function () {
    $roles = createDashboardRoles();
    $user = User::factory()->create(['role_id' => $roles['Staff']->id]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard');
});

test('client is redirected back instead of seeing the admin dashboard', function () {
    $roles = createDashboardRoles();
    $user = User::factory()->create(['role_id' => $roles['Client']->id]);

    $this->actingAs($user)
        ->from(route('client.profile'))
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('client.profile'))
        ->assertStatus(302);
});

test('client falls back to home when there is no previous page', function () {
    $roles = createDashboardRoles();
    $user = User::factory()->create(['role_id' => $roles['Client']->id]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('home'));
});
