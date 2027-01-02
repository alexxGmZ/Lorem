<?php

use App\Livewire\Home;
use App\Models\Post;
use App\Models\PostVote;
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

    $newestPost = createHomePost($client, 'Post 1', 1);

    foreach (range(2, 11) as $i) {
        createHomePost($client, "Post {$i}", $i);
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

test('a user can upvote a post and toggle the vote off', function () {
    $roles = createHomeRoles();
    $poster = User::factory()->create(['role_id' => $roles['Client']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);
    $post = createHomePost($poster, 'Votable post', 1);

    $component = Livewire::actingAs($client)->test(Home::class);

    expect($component->get('posts')->firstWhere('id', $post->id)->upvotes_count)->toBe(0)
        ->and($component->get('posts')->firstWhere('id', $post->id)->downvotes_count)->toBe(0);

    $component->call('upvotePost', $post->id);

    $loadedPost = $component->get('posts')->firstWhere('id', $post->id);

    expect(PostVote::where('post_id', $post->id)->where('user_id', $client->id)->value('value'))->toBe(PostVote::UPVOTE)
        ->and($loadedPost->upvotes_count)->toBe(1)
        ->and($loadedPost->downvotes_count)->toBe(0)
        ->and($loadedPost->upvoted_by_me)->toBeTrue()
        ->and($loadedPost->downvoted_by_me)->toBeFalse();

    $component->call('upvotePost', $post->id);

    $loadedPost = $component->get('posts')->firstWhere('id', $post->id);

    expect(PostVote::where('post_id', $post->id)->where('user_id', $client->id)->exists())->toBeFalse()
        ->and($loadedPost->upvotes_count)->toBe(0)
        ->and($loadedPost->upvoted_by_me)->toBeFalse();
});

test('downvoting switches an upvote to a single downvote', function () {
    $roles = createHomeRoles();
    $poster = User::factory()->create(['role_id' => $roles['Client']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);
    $post = createHomePost($poster, 'Switch vote post', 1);

    $component = Livewire::actingAs($client)->test(Home::class);

    $component->call('upvotePost', $post->id)
        ->call('downvotePost', $post->id);

    $loadedPost = $component->get('posts')->firstWhere('id', $post->id);

    expect(PostVote::where('post_id', $post->id)->where('user_id', $client->id)->count())->toBe(1)
        ->and(PostVote::where('post_id', $post->id)->where('user_id', $client->id)->value('value'))->toBe(PostVote::DOWNVOTE)
        ->and($loadedPost->upvotes_count)->toBe(0)
        ->and($loadedPost->downvotes_count)->toBe(1)
        ->and($loadedPost->upvoted_by_me)->toBeFalse()
        ->and($loadedPost->downvoted_by_me)->toBeTrue();

    $component->call('downvotePost', $post->id);

    $loadedPost = $component->get('posts')->firstWhere('id', $post->id);

    expect(PostVote::where('post_id', $post->id)->exists())->toBeFalse()
        ->and($loadedPost->downvotes_count)->toBe(0)
        ->and($loadedPost->downvoted_by_me)->toBeFalse();
});

test('upvotes and downvotes are counted separately per post', function () {
    $roles = createHomeRoles();
    $poster = User::factory()->create(['role_id' => $roles['Client']->id]);
    $post = createHomePost($poster, 'Popular post', 1);
    $viewer = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 10) as $i) {
        PostVote::create([
            'post_id' => $post->id,
            'user_id' => User::factory()->create(['role_id' => $roles['Client']->id])->id,
            'value'   => PostVote::UPVOTE,
        ]);
    }

    foreach (range(1, 5) as $i) {
        PostVote::create([
            'post_id' => $post->id,
            'user_id' => User::factory()->create(['role_id' => $roles['Client']->id])->id,
            'value'   => PostVote::DOWNVOTE,
        ]);
    }

    $component = Livewire::actingAs($viewer)->test(Home::class);
    $loadedPost = $component->get('posts')->firstWhere('id', $post->id);

    expect($loadedPost->upvotes_count)->toBe(10)
        ->and($loadedPost->downvotes_count)->toBe(5)
        ->and($loadedPost->upvoted_by_me)->toBeFalse()
        ->and($loadedPost->downvoted_by_me)->toBeFalse();
});

test('guests are prompted to log in when voting', function () {
    $roles = createHomeRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);
    $post = createHomePost($client, 'Guest vote attempt', 1);

    Livewire::test(Home::class)
        ->call('upvotePost', $post->id)
        ->assertNoRedirect();

    expect(PostVote::count())->toBe(0);
});

test('a user cannot vote on their own post', function () {
    $roles = createHomeRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);
    $post = createHomePost($client, 'Own post', 1);

    $component = Livewire::actingAs($client)->test(Home::class);

    $component->call('upvotePost', $post->id)
        ->call('downvotePost', $post->id);

    $loadedPost = $component->get('posts')->firstWhere('id', $post->id);

    expect(PostVote::count())->toBe(0)
        ->and($loadedPost->upvotes_count)->toBe(0)
        ->and($loadedPost->downvotes_count)->toBe(0)
        ->and($loadedPost->upvoted_by_me)->toBeFalse()
        ->and($loadedPost->downvoted_by_me)->toBeFalse();
});
