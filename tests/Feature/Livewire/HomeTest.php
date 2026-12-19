<?php

use App\Livewire\Home;
use App\Models\Post;
use App\Models\User;
use App\Models\UserRole;
use Livewire\Livewire;

/**
 * Create the three application roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createHomeRoles(): array
{
    return [
        'Admin'  => UserRole::create(['role' => 'Admin']),
        'Staff'  => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

/**
 * Create a post with a fixed creation time for feed ordering tests.
 *
 * @param  User  $poster
 * @param  string  $caption
 * @param  int  $minutesAgo
 * @return Post
 */
function createHomePost(User $poster, string $caption, int $minutesAgo): Post
{
    $post = Post::create([
        'poster_id' => $poster->id,
        'caption'   => $caption,
    ]);

    $post->forceFill(['created_at' => now()->subMinutes($minutesAgo)])->save();

    return $post;
}

test('the home feed loads the ten newest posts first', function () {
    $roles  = createHomeRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 12) as $i) {
        createHomePost($client, "Post {$i}", $i);
    }

    $component = Livewire::test(Home::class);

    expect($component->get('posts'))->toHaveCount(10)
        ->and($component->get('posts')->pluck('caption')->all())->toBe([
            'Post 1', 'Post 2', 'Post 3', 'Post 4', 'Post 5',
            'Post 6', 'Post 7', 'Post 8', 'Post 9', 'Post 10',
        ]);
});

test('the home feed loads the next batch when more is requested', function () {
    $roles  = createHomeRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 12) as $i) {
        createHomePost($client, "Post {$i}", $i);
    }

    $component = Livewire::test(Home::class);

    $component->call('loadMore');

    expect($component->get('posts'))->toHaveCount(12)
        ->and($component->get('posts')->pluck('caption')->all())->toBe([
            'Post 1', 'Post 2', 'Post 3', 'Post 4', 'Post 5', 'Post 6',
            'Post 7', 'Post 8', 'Post 9', 'Post 10', 'Post 11', 'Post 12',
        ])
        ->and($component->get('hasMore'))->toBeFalse();

    $component->call('loadMore');

    expect($component->get('posts'))->toHaveCount(12);
});

test('the home feed stops when there are exactly ten posts', function () {
    $roles  = createHomeRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 10) as $i) {
        createHomePost($client, "Post {$i}", $i);
    }

    $component = Livewire::test(Home::class);

    expect($component->get('posts'))->toHaveCount(10)
        ->and($component->get('hasMore'))->toBeFalse();
});

test('the home feed is empty when there are no posts', function () {
    $component = Livewire::test(Home::class);

    expect($component->get('posts'))->toHaveCount(0)
        ->and($component->get('hasMore'))->toBeFalse();
});

test('the home feed renders the scroll sentinel only while more posts exist', function () {
    $roles  = createHomeRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 11) as $i) {
        $post = createHomePost($client, "Post {$i}", $i);

        if ($i === 1) {
            $newestPost = $post;
        }
    }

    $component = Livewire::test(Home::class);

    $component->assertSeeHtml('wire:key="post-'.$newestPost->id.'"')
        ->assertSeeHtml('wire:intersect="loadMore"');

    $component->call('loadMore')
        ->assertDontSeeHtml('wire:intersect="loadMore"');
});

test('the home feed includes posts from every role', function () {
    $roles = createHomeRoles();

    $admin  = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff  = User::factory()->create(['role_id' => $roles['Staff']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    createHomePost($admin, 'Admin post', 3);
    createHomePost($staff, 'Staff post', 2);
    createHomePost($client, 'Client post', 1);

    $component = Livewire::test(Home::class);

    expect($component->get('posts')->pluck('caption')->all())->toBe([
        'Client post', 'Staff post', 'Admin post',
    ]);
});
