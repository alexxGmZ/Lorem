<?php

use App\Livewire\Admin\Posts;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/**
 * Create the three application roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createPostsRoles(): array
{
    return [
        'Admin'  => UserRole::create(['role' => 'Admin']),
        'Staff'  => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

/**
 * Create a post authored by the given user.
 *
 * @param  User  $poster
 * @param  string  $caption
 * @return Post
 */
function createPostsPost(User $poster, string $caption): Post
{
    return Post::create([
        'poster_id' => $poster->id,
        'caption'   => $caption,
    ]);
}

/**
 * Read the paginator backing the rendered client posts table.
 *
 * @param  \Livewire\Features\SupportTesting\Testable  $component
 * @return LengthAwarePaginator
 */
function postsPaginator($component): LengthAwarePaginator
{
    return $component->viewData('clientPosts');
}

test('guests are redirected to login from the posts page', function () {
    $this->get(route('admin.posts'))->assertRedirect(route('login'));
});

test('clients cannot access the posts page', function () {
    $roles = createPostsRoles();
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    $this->actingAs($client)
        ->get(route('admin.posts'))
        ->assertRedirect(route('home'));
});

test('staff can access the posts page', function () {
    $roles = createPostsRoles();
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    $this->actingAs($staff)
        ->get(route('admin.posts'))
        ->assertOk();
});

test('admin can access the posts page', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $this->actingAs($admin)
        ->get(route('admin.posts'))
        ->assertOk();
});

test('only posts authored by clients are listed', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    $clientPost = createPostsPost($client, 'A post written by a client');
    createPostsPost($admin, 'A post written by an admin');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    expect(postsPaginator($component)->pluck('id')->all())->toBe([$clientPost->id])
        ->and($component->viewData('adminPosts')->pluck('caption')->all())->toBe(['A post written by an admin']);

    $component->assertSee('A post written by a client');
});

test('the pagination count defaults to 20', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->assertSet('clientPostsPaginationCount', 20);

    expect(postsPaginator($component)->perPage())->toBe(20);
});

test('the pagination count selector offers 20, 50 and 100 rows', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    Livewire::actingAs($admin)
        ->test(Posts::class)
        ->assertSeeHtml('wire:model.live="clientPostsPaginationCount"')
        ->assertSeeHtml('<option value="20">20</option>')
        ->assertSeeHtml('<option value="50">50</option>')
        ->assertSeeHtml('<option value="100">100</option>');
});

test('changing the pagination count limits the rows per page', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 120) as $i) {
        createPostsPost($client, "Client post {$i}");
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    foreach ([50, 100] as $count) {
        $component->set('clientPostsPaginationCount', $count);

        expect(postsPaginator($component)->perPage())->toBe($count)
            ->and(postsPaginator($component))->toHaveCount($count)
            ->and(postsPaginator($component)->total())->toBe(120);
    }
});

test('the last page only renders the remaining client posts', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 25) as $i) {
        createPostsPost($client, "Client post {$i}");
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('clientPostsPaginationCount', 20)
        ->call('gotoPage', 2, 'clientPage');

    expect(postsPaginator($component))->toHaveCount(5);
});

test('the selected pagination count persists across pages', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 60) as $i) {
        createPostsPost($client, "Client post {$i}");
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('clientPostsPaginationCount', 50)
        ->call('gotoPage', 2, 'clientPage')
        ->assertSet('clientPostsPaginationCount', 50);

    expect(postsPaginator($component)->perPage())->toBe(50)
        ->and(postsPaginator($component))->toHaveCount(10);
});

test('long captions are rendered in full for the visually clamped table cell', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    createPostsPost($client, 'one two three four five six seven eight nine ten eleven twelve');

    Livewire::actingAs($admin)
        ->test(Posts::class)
        ->assertSee('one two three four five six seven eight nine ten eleven twelve')
        ->assertSeeHtml('title="one two three four five six seven eight nine ten eleven twelve"')
        ->assertSeeHtml('class="post-caption-clamp"');
});

test('an admin can create a post with a required caption', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostCaption', '  Sunset over the hills  ')
        ->call('createPost')
        ->assertHasNoErrors()
        ->assertSet('adminPostCaption', '')
        ->assertSet('adminPostImage', null)
        ->assertDispatched('post-saved');

    $post = Post::firstOrFail();

    expect($post->poster_id)->toBe($admin->id)
        ->and($post->caption)->toBe('Sunset over the hills')
        ->and($post->image)->toBeNull();
});

test('a staff member can create a post', function () {
    $roles = createPostsRoles();
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    $component = Livewire::actingAs($staff)->test(Posts::class);

    $component->set('adminPostCaption', 'Staff post')
        ->call('createPost')
        ->assertHasNoErrors();

    expect(Post::firstOrFail()->poster_id)->toBe($staff->id);
});

test('the post caption is required', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostCaption', '   ')
        ->call('createPost')
        ->assertHasErrors(['adminPostCaption' => 'required']);

    expect(Post::count())->toBe(0);
});

test('post images must be jpeg, png or webp and at most 2 MB', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostCaption', 'Post with image')
        ->set('adminPostImage', UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
        ->call('createPost')
        ->assertHasErrors('adminPostImage');

    $component->set('adminPostImage', UploadedFile::fake()->image('large.jpg')->size(2049))
        ->call('createPost')
        ->assertHasErrors(['adminPostImage' => 'max']);

    expect(Post::count())->toBe(0);
});

test('an uploaded post image is stored unchanged', function () {
    Storage::fake('public');

    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $image = UploadedFile::fake()->image('photo.png', 40, 30);
    $bytes = file_get_contents($image->getRealPath());

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostCaption', 'Post with image')
        ->set('adminPostImage', $image)
        ->call('createPost')
        ->assertHasNoErrors();

    $post = Post::firstOrFail();

    expect($post->image)->toStartWith("posts/{$post->id}/")->toEndWith('.png');
    Storage::disk('public')->assertExists($post->image);
    expect(Storage::disk('public')->get($post->image))->toBe($bytes);
});

test('an admin or staff post can be loaded into the edit modal', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);
    $post = createPostsPost($staff, 'Original caption');
    $post->update(['image' => "posts/{$post->id}/old.png"]);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->assertHasNoErrors()
        ->assertSet('editingPostId', $post->id)
        ->assertSet('editingPostImagePath', $post->image)
        ->assertSet('adminPostCaption', 'Original caption')
        ->assertSet('adminPostImage', null)
        ->assertDispatched('open-admin-post-modal');
});

test('the edit modal shows edit mode and save action', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);
    $post = createPostsPost($staff, 'Post to edit');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->assertSeeHtml("wire:click=\"loadEditPost({$post->id})\"");

    $component->call('loadEditPost', $post->id)
        ->assertSee('Edit Post')
        ->assertSee('Save')
        ->assertSeeHtml('wire:click="updatePost"');
});

test('a staff member can update a post caption and keep its existing image', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);
    $post = createPostsPost($admin, 'Original caption');
    $post->update(['image' => "posts/{$post->id}/existing.png"]);

    $component = Livewire::actingAs($staff)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('adminPostCaption', '  Updated caption  ')
        ->call('updatePost')
        ->assertHasNoErrors()
        ->assertSet('editingPostId', null)
        ->assertSet('editingPostImagePath', null)
        ->assertSet('adminPostCaption', '')
        ->assertSet('adminPostImage', null)
        ->assertDispatched('post-saved');

    $post->refresh();

    expect($post->caption)->toBe('Updated caption')
        ->and($post->image)->toBe("posts/{$post->id}/existing.png");
});

test('replacing a post image stores the new image and keeps the old file', function () {
    Storage::fake('public');

    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);
    $post = createPostsPost($staff, 'Post with image');
    $oldPath = "posts/{$post->id}/old.png";

    Storage::disk('public')->put($oldPath, 'old-image-bytes');
    $post->update(['image' => $oldPath]);

    $newImage = UploadedFile::fake()->image('new.png', 40, 30);
    $newBytes = file_get_contents($newImage->getRealPath());

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('adminPostCaption', 'Post with new image')
        ->set('adminPostImage', $newImage)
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

test('updating a post validates the caption and image', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);
    $post = createPostsPost($staff, 'Original caption');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('adminPostCaption', '   ')
        ->call('updatePost')
        ->assertHasErrors(['adminPostCaption' => 'required']);

    $component->set('adminPostCaption', 'Updated caption')
        ->set('adminPostImage', UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
        ->call('updatePost')
        ->assertHasErrors('adminPostImage');

    $component->set('adminPostImage', UploadedFile::fake()->image('large.jpg')->size(2049))
        ->call('updatePost')
        ->assertHasErrors(['adminPostImage' => 'max']);

    expect($post->fresh()->caption)->toBe('Original caption')
        ->and($post->fresh()->image)->toBeNull();
});

test('client-authored posts cannot be loaded or updated through the edit modal', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);
    $post = createPostsPost($client, 'Client caption');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->assertStatus(404);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('editingPostId', $post->id)
        ->set('adminPostCaption', 'Hacked caption')
        ->call('updatePost')
        ->assertStatus(404);

    expect($post->fresh()->caption)->toBe('Client caption');
});

test('post captions are sanitized when created', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostCaption', '<p>Hello <strong>world</strong></p><script>alert(1)</script><div class="bad" onclick="x()">Ignored</div><a href="javascript:alert(1)">bad link</a><a href="https://example.com" target="_blank">good link</a>')
        ->call('createPost')
        ->assertHasNoErrors();

    $caption = Post::firstOrFail()->caption;

    expect($caption)->toContain('<p>Hello <strong>world</strong></p>')
        ->and($caption)->toContain('<a href="https://example.com">good link</a>')
        ->and($caption)->not->toContain('<script')
        ->and($caption)->not->toContain('<div')
        ->and($caption)->not->toContain('class=')
        ->and($caption)->not->toContain('onclick')
        ->and($caption)->not->toContain('javascript:')
        ->and($caption)->not->toContain('target=');
});

test('post captions are sanitized when updated', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $post = createPostsPost($admin, 'Original caption');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->call('loadEditPost', $post->id)
        ->set('adminPostCaption', '<p>Updated <em>caption</em></p><img src="x" onerror="alert(1)">')
        ->call('updatePost')
        ->assertHasNoErrors();

    $caption = $post->fresh()->caption;

    expect($caption)->toBe('<p>Updated <em>caption</em></p>')
        ->and($caption)->not->toContain('<img')
        ->and($caption)->not->toContain('onerror');
});

test('captions with no visible text are rejected when creating or updating', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $post = createPostsPost($admin, 'Original caption');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostCaption', '<p><br></p>')
        ->call('createPost')
        ->assertHasErrors('adminPostCaption');

    expect(Post::count())->toBe(1);

    $component->call('loadEditPost', $post->id)
        ->set('adminPostCaption', '<p>&nbsp;</p>')
        ->call('updatePost')
        ->assertHasErrors('adminPostCaption');

    expect($post->fresh()->caption)->toBe('Original caption');
});

test('legacy unsanitized captions are sanitized when read', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $post = createPostsPost($admin, '<script>alert(1)</script>Plain <strong>text</strong>');

    $fresh = $post->fresh();

    expect($fresh->caption)->not->toContain('<script')
        ->and($fresh->caption)->toContain('Plain <strong>text</strong>')
        ->and($fresh->caption_text)->toBe('Plain text');
});

test('the client posts can be searched by caption or author name', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create([
        'role_id' => $roles['Client']->id,
        'name'    => 'Alice Client',
    ]);
    $otherClient = User::factory()->create([
        'role_id' => $roles['Client']->id,
        'name'    => 'Bob Client',
    ]);

    createPostsPost($client, 'Sunset over the hills');
    createPostsPost($otherClient, 'Morning coffee');
    createPostsPost($admin, 'Admin sunset');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('clientPostsSearch', 'sunset');

    expect(postsPaginator($component)->pluck('caption')->all())->toBe(['Sunset over the hills']);

    $component->set('clientPostsSearch', 'alice');

    expect(postsPaginator($component)->pluck('caption')->all())->toBe(['Sunset over the hills']);
});

test('the admin posts can be searched by caption or author name', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create([
        'role_id' => $roles['Admin']->id,
        'name'    => 'Alice Admin',
    ]);
    $staff = User::factory()->create([
        'role_id' => $roles['Staff']->id,
        'name'    => 'Bob Staff',
    ]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    createPostsPost($staff, 'Staff sunset');
    createPostsPost($admin, 'Admin morning');
    createPostsPost($client, 'Client sunset');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostsSearch', 'sunset');

    expect($component->viewData('adminPosts')->pluck('caption')->all())->toBe(['Staff sunset']);

    $component->set('adminPostsSearch', 'alice');

    expect($component->viewData('adminPosts')->pluck('caption')->all())->toBe(['Admin morning']);
});

test('changing the admin post search resets the pagination page', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    foreach (range(1, 25) as $i) {
        createPostsPost($admin, "Admin post {$i}");
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('adminPostsPaginationCount', 10)
        ->call('gotoPage', 2, 'adminPage')
        ->set('adminPostsSearch', 'Admin');

    expect($component->viewData('adminPosts')->currentPage())->toBe(1);
});

test('paging the client posts does not move the admin posts page', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 25) as $i) {
        createPostsPost($client, "Client post {$i}");
        createPostsPost($admin, "Admin post {$i}");
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->call('gotoPage', 2, 'clientPage');

    expect(postsPaginator($component)->currentPage())->toBe(2)
        ->and($component->viewData('adminPosts')->currentPage())->toBe(1);
});

test('changing the client post search resets the pagination page', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    foreach (range(1, 25) as $i) {
        createPostsPost($client, "Client post {$i}");
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('clientPostsPaginationCount', 20)
        ->call('gotoPage', 2, 'clientPage')
        ->set('clientPostsSearch', 'Client');

    expect(postsPaginator($component)->currentPage())->toBe(1);
});

test('the post metrics chart counts daily posts and unique daily posters', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);
    $otherClient = User::factory()->create(['role_id' => $roles['Client']->id]);
    $today = now()->startOfDay();

    $this->travelTo($today->copy()->subDay()->setTime(12, 0));
    createPostsPost($client, 'Yesterday one');
    createPostsPost($client, 'Yesterday two');
    createPostsPost($otherClient, 'Yesterday three');

    $this->travelTo($today->copy()->setTime(12, 0));
    createPostsPost($client, 'Today one');
    createPostsPost($admin, 'Today two');
    $deleted = createPostsPost($client, 'Deleted today');
    $deleted->delete();

    $chart = Livewire::actingAs($admin)
        ->test(Posts::class)
        ->viewData('postMetricsChart');

    expect($chart['labels'])->toHaveCount(14)
        ->and($chart['datasets'][0]['label'])->toBe('Posts')
        ->and($chart['datasets'][1]['label'])->toBe('Posters')
        ->and($chart['datasets'][0]['data'][12])->toBe(3)
        ->and($chart['datasets'][1]['data'][12])->toBe(2)
        ->and($chart['datasets'][0]['data'][13])->toBe(2)
        ->and($chart['datasets'][1]['data'][13])->toBe(2);
});

test('the post metrics chart fills days without posts with zeros', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $chart = Livewire::actingAs($admin)
        ->test(Posts::class)
        ->viewData('postMetricsChart');

    expect($chart['labels'])->toHaveCount(14)
        ->and($chart['labels'][0])->toBe(now()->subDays(13)->format('M j'))
        ->and($chart['labels'][13])->toBe(now()->format('M j'))
        ->and($chart['datasets'][0]['data'])->each->toBe(0)
        ->and($chart['datasets'][1]['data'])->each->toBe(0);
});

test('changing the post metrics day range resizes the chart and dispatches an update', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    createPostsPost($admin, 'Today post');

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $component->set('postMetricsDays', 30)
        ->assertSet('postMetricsDays', 30)
        ->assertDispatched('post-metrics-chart-updated');

    $chart = $component->viewData('postMetricsChart');

    expect($chart['labels'])->toHaveCount(30)
        ->and($chart['datasets'][0]['data'][29])->toBe(1)
        ->and($chart['datasets'][1]['data'][29])->toBe(1);
});

test('the admin posts tables load separate vote counts', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    $adminPost = createPostsPost($admin, 'Admin post');
    $clientPost = createPostsPost($client, 'Client post');

    foreach ([
        [$adminPost, PostVote::UPVOTE, 2],
        [$adminPost, PostVote::DOWNVOTE, 1],
        [$clientPost, PostVote::UPVOTE, 4],
        [$clientPost, PostVote::DOWNVOTE, 3],
    ] as [$post, $value, $count]) {
        for ($i = 1; $i <= $count; $i++) {
            PostVote::create([
                'post_id' => $post->id,
                'user_id' => User::factory()->create(['role_id' => $roles['Client']->id])->id,
                'value'   => $value,
            ]);
        }
    }

    $component = Livewire::actingAs($admin)->test(Posts::class);

    $loadedAdminPost = $component->viewData('adminPosts')->firstWhere('id', $adminPost->id);
    $loadedClientPost = $component->viewData('clientPosts')->firstWhere('id', $clientPost->id);

    expect($loadedAdminPost->upvotes_count)->toBe(2)
        ->and($loadedAdminPost->downvotes_count)->toBe(1)
        ->and($loadedClientPost->upvotes_count)->toBe(4)
        ->and($loadedClientPost->downvotes_count)->toBe(3);
});
