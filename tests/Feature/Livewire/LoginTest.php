<?php

use App\Livewire\Auth\Login;
use App\Models\User;
use App\Models\UserRole;
use Livewire\Livewire;

/**
 * Create the three seeded roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createRoles(): array
{
    return [
        'Admin' => UserRole::create(['role' => 'Admin']),
        'Staff' => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

test('guest can view login page', function () {
    $response = $this->get('/login');

    $response->assertOk();
    $response->assertSee('Welcome back');
});

test('admin and staff can log in with valid credentials', function (string $roleName) {
    $roles = createRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles[$roleName]->id,
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
})->with(['Admin', 'Staff']);

test('client is redirected to client profile after login', function () {
    $roles = createRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles['Client']->id,
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('client.profile'));

    $this->assertAuthenticatedAs($user);
});

test('login fails with invalid credentials', function () {
    $roles = createRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles['Admin']->id,
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasErrors('email');

    $this->assertGuest();
});

test('login validates email and password', function () {
    Livewire::test(Login::class)
        ->set('email', '')
        ->set('password', '')
        ->call('login')
        ->assertHasErrors(['email', 'password']);

    $this->assertGuest();
});

test('login is throttled after 5 failed attempts', function () {
    $roles = createRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles['Admin']->id,
    ]);

    for ($i = 0; $i < 5; $i++) {
        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'wrong-password')
            ->call('login');
    }

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasErrors('email');
});

test('a blocked account cannot log in', function (string $roleName) {
    $roles = createRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles[$roleName]->id,
        'blocked' => true,
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertHasErrors('email');

    $this->assertGuest();
})->with(['Admin', 'Staff', 'Client']);
