<?php

use App\Livewire\Client\Posts as ClientPosts;
use App\Models\Post;
use App\Models\User;
use App\Models\UserRole;
use Livewire\Livewire;

/**
 * Create the three roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createClientViewRoles(): array
{
    return [
        'Admin'  => UserRole::create(['role' => 'Admin']),
        'Staff'  => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

/**
 * Create a user with the given role.
 */
function createClientViewUser(string $role): User
{
    $roles = createClientViewRoles();

    return User::factory()->create(['role_id' => $roles[$role]->id]);
}

test('guests are redirected to login from client pages', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with([
    ['client.profile'],
    ['client.posts'],
]);

test('clients can access client pages', function (string $routeName) {
    $client = createClientViewUser('Client');

    $this->actingAs($client)
        ->get(route($routeName))
        ->assertOk();
})->with([
    ['client.profile'],
    ['client.posts'],
]);

test('non-clients are sent back from client pages', function (string $role, string $routeName) {
    $user = createClientViewUser($role);

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertRedirect(route('home'));
})->with([
    ['Admin', 'client.profile'],
    ['Admin', 'client.posts'],
    ['Staff', 'client.profile'],
    ['Staff', 'client.posts'],
]);

test('non-clients are redirected back to their previous page from client pages', function () {
    $admin = createClientViewUser('Admin');

    $this->actingAs($admin)
        ->from(route('admin.dashboard'))
        ->get(route('client.profile'))
        ->assertRedirect(route('admin.dashboard'));
});

test('a client can only load their own post for editing', function () {
    $client = createClientViewUser('Client');
    $otherClient = User::factory()->create(['role_id' => $client->role_id]);

    $ownPost = Post::create(['poster_id' => $client->id, 'caption' => 'Own post']);
    $otherPost = Post::create(['poster_id' => $otherClient->id, 'caption' => 'Other post']);

    Livewire::actingAs($client)
        ->test(ClientPosts::class)
        ->call('loadEditPost', $ownPost->id)
        ->assertSet('editingPostId', $ownPost->id)
        ->assertSet('postCaption', 'Own post');

    Livewire::actingAs($client)
        ->test(ClientPosts::class)
        ->call('loadEditPost', $otherPost->id)
        ->assertNotFound();
});
