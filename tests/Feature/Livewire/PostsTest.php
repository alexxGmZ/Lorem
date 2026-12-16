<?php

use App\Livewire\Admin\Posts;
use App\Models\Post;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Pagination\LengthAwarePaginator;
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

    expect(postsPaginator($component)->pluck('id')->all())->toBe([$clientPost->id]);

    $component->assertSee('A post written by a client')
        ->assertDontSee('A post written by an admin');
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
        ->call('gotoPage', 2);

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
        ->call('gotoPage', 2)
        ->assertSet('clientPostsPaginationCount', 50);

    expect(postsPaginator($component)->perPage())->toBe(50)
        ->and(postsPaginator($component))->toHaveCount(10);
});

test('long captions are truncated to ten words in the table', function () {
    $roles = createPostsRoles();
    $admin = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $client = User::factory()->create(['role_id' => $roles['Client']->id]);

    createPostsPost($client, 'one two three four five six seven eight nine ten eleven twelve');

    Livewire::actingAs($admin)
        ->test(Posts::class)
        ->assertSee('one two three four five six seven eight nine ten...')
        ->assertDontSee('eleven twelve');
});
