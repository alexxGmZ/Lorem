<?php

use App\Livewire\Client\Posts;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/**
 * Create the three roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createClientPostsRoles(): array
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
function createClientPostsUser(string $role): User
{
    $roles = createClientPostsRoles();

    return User::factory()->create(['role_id' => $roles[$role]->id]);
}

/**
 * Create a post attributed to the given user.
 */
function createClientPostsPost(User $poster, string $caption): Post
{
    return Post::create([
        'poster_id' => $poster->id,
        'caption'   => $caption,
    ]);
}

test('a client post can be loaded into the edit modal', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Original caption');
    $post->update(['image' => "posts/{$post->id}/old.png"]);

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->assertHasNoErrors()
        ->assertSet('editingPostId', $post->id)
        ->assertSet('editingPostImagePath', $post->image)
        ->assertSet('postCaption', 'Original caption')
        ->assertSet('postImage', null)
        ->assertDispatched('open-client-post-modal');
});

test('the edit modal shows edit mode and save action', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Post to edit');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->assertSeeHtml("wire:click=\"loadEditPost({$post->id})\"");

    $component->call('loadEditPost', $post->id)
        ->assertSee('Edit Post')
        ->assertSee('Save')
        ->assertSeeHtml('wire:click="updatePost"');
});

test('a client can update their own post caption and keep the existing image', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Original caption');
    $post->update(['image' => "posts/{$post->id}/existing.png"]);

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('postCaption', '  Updated caption  ')
        ->call('updatePost')
        ->assertHasNoErrors()
        ->assertSet('editingPostId', null)
        ->assertSet('editingPostImagePath', null)
        ->assertSet('postCaption', '')
        ->assertSet('postImage', null)
        ->assertDispatched('post-saved');

    $post->refresh();

    expect($post->caption)->toBe('Updated caption')
        ->and($post->image)->toBe("posts/{$post->id}/existing.png");
});

test('replacing a client post image stores the new image and keeps the old file', function () {
    Storage::fake('public');

    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Post with image');
    $oldPath = "posts/{$post->id}/old.png";

    Storage::disk('public')->put($oldPath, 'old-image-bytes');
    $post->update(['image' => $oldPath]);

    $newImage = UploadedFile::fake()->image('new.png', 40, 30);
    $newBytes = file_get_contents($newImage->getRealPath());

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('postCaption', 'Post with new image')
        ->set('postImage', $newImage)
        ->call('updatePost')
        ->assertHasNoErrors()
        ->assertDispatched('post-saved');

    $post->refresh();

    expect($post->caption)->toBe('Post with new image')
        ->and($post->image)->not->toBe($oldPath)
        ->and($post->image)->toStartWith("posts/{$post->id}/")
        ->and($post->image)->toEndWith('.png');

    Storage::disk('public')->assertExists($post->image);
    expect(Storage::disk('public')->get($post->image))->toBe($newBytes)
        ->and(Storage::disk('public')->get($oldPath))->toBe('old-image-bytes');
});

test('updating a client post validates the caption and image', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Original caption');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('postCaption', '   ')
        ->call('updatePost')
        ->assertHasErrors(['postCaption' => 'required']);

    $component->set('postCaption', 'Updated caption')
        ->set('postImage', UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
        ->call('updatePost')
        ->assertHasErrors('postImage');

    $component->set('postImage', UploadedFile::fake()->image('large.jpg')->size(2049))
        ->call('updatePost')
        ->assertHasErrors(['postImage' => 'max']);

    expect($post->fresh()->caption)->toBe('Original caption')
        ->and($post->fresh()->image)->toBeNull();
});

test('clients cannot load or update posts they do not own', function () {
    $client = createClientPostsUser('Client');
    $otherClient = User::factory()->create(['role_id' => $client->role_id]);
    $admin = User::factory()->create(['role_id' => UserRole::where('role', 'Admin')->value('id')]);

    $otherClientPost = createClientPostsPost($otherClient, 'Other client caption');
    $adminPost = createClientPostsPost($admin, 'Admin caption');

    foreach ([$otherClientPost, $adminPost] as $post) {
        Livewire::actingAs($client)
            ->test(Posts::class)
            ->call('loadEditPost', $post->id)
            ->assertNotFound();

        Livewire::actingAs($client)
            ->test(Posts::class)
            ->set('editingPostId', $post->id)
            ->set('postCaption', 'Hacked caption')
            ->call('updatePost')
            ->assertNotFound();

        expect($post->fresh()->caption)->toBe($post->caption);
    }
});

test('client post captions are sanitized when updated', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Original caption');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('postCaption', '<p>Updated <em>caption</em></p><img src="x" onerror="alert(1)">')
        ->call('updatePost')
        ->assertHasNoErrors();

    $caption = $post->fresh()->caption;

    expect($caption)->toBe('<p>Updated <em>caption</em></p>')
        ->and($caption)->not->toContain('<img')
        ->and($caption)->not->toContain('onerror');
});

test('client captions with no visible text are rejected when updating', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Original caption');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('postCaption', '<p>&nbsp;</p>')
        ->call('updatePost')
        ->assertHasErrors('postCaption');

    expect($post->fresh()->caption)->toBe('Original caption');
});

test('a client can create a post with a required caption', function () {
    $client = createClientPostsUser('Client');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->set('postCaption', '  Sunset over the hills  ')
        ->call('createPost')
        ->assertHasNoErrors()
        ->assertSet('postCaption', '')
        ->assertSet('postImage', null)
        ->assertDispatched('post-saved');

    $post = Post::firstOrFail();

    expect($post->poster_id)->toBe($client->id)
        ->and($post->caption)->toBe('Sunset over the hills')
        ->and($post->image)->toBeNull();
});

test('creating a client post requires a caption', function () {
    $client = createClientPostsUser('Client');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->set('postCaption', '   ')
        ->call('createPost')
        ->assertHasErrors(['postCaption' => 'required']);

    expect(Post::count())->toBe(0);
});

test('client post images must be jpeg, png or webp and at most 2 MB', function () {
    $client = createClientPostsUser('Client');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->set('postCaption', 'Post with image')
        ->set('postImage', UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
        ->call('createPost')
        ->assertHasErrors('postImage');

    $component->set('postImage', UploadedFile::fake()->image('large.jpg')->size(2049))
        ->call('createPost')
        ->assertHasErrors(['postImage' => 'max']);

    expect(Post::count())->toBe(0);
});

test('an uploaded client post image is stored unchanged', function () {
    Storage::fake('public');

    $client = createClientPostsUser('Client');
    $image = UploadedFile::fake()->image('photo.png', 40, 30);
    $bytes = file_get_contents($image->getRealPath());

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->set('postCaption', 'Post with image')
        ->set('postImage', $image)
        ->call('createPost')
        ->assertHasNoErrors();

    $post = Post::firstOrFail();

    expect($post->image)->toStartWith("posts/{$post->id}/")->toEndWith('.png');
    Storage::disk('public')->assertExists($post->image);
    expect(Storage::disk('public')->get($post->image))->toBe($bytes);
});

test('client post captions are sanitized when created', function () {
    $client = createClientPostsUser('Client');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->set('postCaption', '<p>Hello <strong>world</strong></p><script>alert(1)</script>')
        ->call('createPost')
        ->assertHasNoErrors();

    $caption = Post::firstOrFail()->caption;

    expect($caption)->toBe('<p>Hello <strong>world</strong></p>')
        ->and($caption)->not->toContain('<script');
});

test('client captions with no visible text are rejected when creating', function () {
    $client = createClientPostsUser('Client');

    $component = Livewire::actingAs($client)->test(Posts::class);

    $component->set('postCaption', '<p><br></p>')
        ->call('createPost')
        ->assertHasErrors('postCaption');

    expect(Post::count())->toBe(0);
});

test('my posts show separate upvote and downvote counts', function () {
    $client = createClientPostsUser('Client');
    $post = createClientPostsPost($client, 'Post with votes');

    foreach (range(1, 3) as $i) {
        PostVote::create([
            'post_id' => $post->id,
            'user_id' => User::factory()->create(['role_id' => $client->role_id])->id,
            'value'   => PostVote::UPVOTE,
        ]);
    }

    foreach (range(1, 2) as $i) {
        PostVote::create([
            'post_id' => $post->id,
            'user_id' => User::factory()->create(['role_id' => $client->role_id])->id,
            'value'   => PostVote::DOWNVOTE,
        ]);
    }

    $component = Livewire::actingAs($client)->test(Posts::class);
    $loadedPost = $component->viewData('posts')->firstWhere('id', $post->id);

    expect($loadedPost->upvotes_count)->toBe(3)
        ->and($loadedPost->downvotes_count)->toBe(2);

    $component->assertSeeHtml('3')
        ->assertSeeHtml('2');
});
