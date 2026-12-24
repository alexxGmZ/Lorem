<?php

use App\Livewire\Admin\ActivityLogs;
use App\Models\Post;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

/**
 * Create the three application roles and return them keyed by name.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function createActivityLogsRoles(): array
{
    return [
        'Admin'  => UserRole::create(['role' => 'Admin']),
        'Staff'  => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

/**
 * Create an admin user allowed to view the activity logs page.
 *
 * @return User
 */
function createActivityLogsAdmin(): User
{
    $roles = createActivityLogsRoles();

    return User::factory()->create(['role_id' => $roles['Admin']->id]);
}

/**
 * Create the given number of activity log entries.
 *
 * @param  int  $count
 * @return void
 */
function createLogEntries(int $count): void
{
    // Models like User log their own creation activity; keep the counts deterministic.
    Activity::query()->delete();

    for ($i = 1; $i <= $count; $i++) {
        activity()->log("Log entry {$i}");
    }
}

/**
 * Read the paginator backing the rendered activity logs table.
 *
 * @param  \Livewire\Features\SupportTesting\Testable  $component
 * @return LengthAwarePaginator
 */
function activityLogsPaginator($component): LengthAwarePaginator
{
    return $component->viewData('activityLogs');
}

test('guests are redirected to login from the activity logs page', function () {
    $this->get(route('admin.logs'))->assertRedirect(route('login'));
});

test('staff cannot access the activity logs page', function () {
    $roles = createActivityLogsRoles();
    $staff = User::factory()->create(['role_id' => $roles['Staff']->id]);

    $this->actingAs($staff)
        ->get(route('admin.logs'))
        ->assertRedirect(route('home'));
});

test('the login attempts chart counts daily logins, failures and unique users', function () {
    $admin = createActivityLogsAdmin();
    Activity::query()->delete();

    $colleague = User::factory()->create(['role_id' => $admin->role_id]);

    $this->travelTo(now()->subDays(2)->setTime(10, 0));
    activity('auth')->causedBy($admin)->event('login')->log('Logged in');
    activity('auth')->causedBy($admin)->event('login')->log('Logged in');
    activity('auth')->causedBy($colleague)->event('login')->log('Logged in');
    activity('auth')->event('failed_login')->log('Failed login');

    $this->travelTo(now()->subDays(9)->setTime(10, 0));
    activity('auth')->causedBy($admin)->event('login')->log('Outside the window');
    activity('auth')->event('failed_login')->log('Outside the window');

    $this->travelBack();

    $chart = Livewire::actingAs($admin)
        ->test(ActivityLogs::class)
        ->set('loginAttemptsDays', 7)
        ->viewData('loginAttemptsChart');

    expect($chart['labels'])->toHaveCount(7)
        ->and($chart['datasets'][0]['label'])->toBe('Successful')
        ->and($chart['datasets'][1]['label'])->toBe('Failed')
        ->and($chart['datasets'][2]['label'])->toBe('Unique Users')
        ->and($chart['datasets'][0]['data'])->each->toBeInt()
        ->and($chart['datasets'][0]['data'][4])->toBe(3)
        ->and($chart['datasets'][1]['data'][4])->toBe(1)
        ->and($chart['datasets'][2]['data'][4])->toBe(2)
        ->and(array_sum($chart['datasets'][0]['data']))->toBe(3)
        ->and(array_sum($chart['datasets'][1]['data']))->toBe(1)
        ->and(array_sum($chart['datasets'][2]['data']))->toBe(2);
});

test('the subject column shows a truncated caption for post logs', function () {
    $admin = createActivityLogsAdmin();
    Activity::query()->delete();

    $post = Post::create([
        'poster_id' => $admin->id,
        'caption'   => 'one two three four five six seven eight nine ten eleven twelve',
    ]);

    $log = Activity::query()->where('log_name', 'post')->latest('id')->firstOrFail();

    expect(Livewire::actingAs($admin)->test(ActivityLogs::class)->instance()->subjectLabel($log))
        ->toBe('one two three four five...');

    $post->delete();

    $deletedLog = Activity::query()->where('log_name', 'post')->where('event', 'deleted')->firstOrFail();

    expect(Livewire::actingAs($admin)->test(ActivityLogs::class)->instance()->subjectLabel($deletedLog))
        ->toBe('one two three four five...');
});

test('the subject column still shows the user name for user logs', function () {
    $admin = createActivityLogsAdmin();
    Activity::query()->delete();

    $admin->update(['name' => 'Renamed Admin']);

    $log = Activity::query()->where('log_name', 'user')->where('event', 'updated')->latest('id')->firstOrFail();

    expect(Livewire::actingAs($admin)->test(ActivityLogs::class)->instance()->subjectLabel($log))
        ->toBe('Renamed Admin');
});

test('the pagination count defaults to 20', function () {
    $admin = createActivityLogsAdmin();
    createLogEntries(25);

    $component = Livewire::actingAs($admin)->test(ActivityLogs::class);

    $component->assertSet('paginationCount', 20);

    expect(activityLogsPaginator($component)->perPage())->toBe(20)
        ->and(activityLogsPaginator($component))->toHaveCount(20);
});

test('the pagination count selector offers 20, 50 and 100 rows', function () {
    $admin = createActivityLogsAdmin();

    Livewire::actingAs($admin)
        ->test(ActivityLogs::class)
        ->assertSeeHtml('wire:model.live="paginationCount"')
        ->assertSeeHtml('<option value="20">20</option>')
        ->assertSeeHtml('<option value="50">50</option>')
        ->assertSeeHtml('<option value="100">100</option>');
});

test('changing the pagination count limits the rows per page', function () {
    $admin = createActivityLogsAdmin();
    createLogEntries(120);

    $component = Livewire::actingAs($admin)->test(ActivityLogs::class);

    foreach ([50, 100] as $count) {
        $component->set('paginationCount', $count);

        expect(activityLogsPaginator($component)->perPage())->toBe($count)
            ->and(activityLogsPaginator($component))->toHaveCount($count)
            ->and(activityLogsPaginator($component)->total())->toBe(120);
    }
});

test('the last page only renders the remaining rows', function () {
    $admin = createActivityLogsAdmin();
    createLogEntries(25);

    $component = Livewire::actingAs($admin)->test(ActivityLogs::class);

    $component->set('paginationCount', 20)
        ->call('gotoPage', 2);

    expect(activityLogsPaginator($component))->toHaveCount(5);
});

test('the selected pagination count persists across pages', function () {
    $admin = createActivityLogsAdmin();
    createLogEntries(60);

    $component = Livewire::actingAs($admin)->test(ActivityLogs::class);

    $component->set('paginationCount', 50)
        ->call('gotoPage', 2)
        ->assertSet('paginationCount', 50);

    expect(activityLogsPaginator($component)->perPage())->toBe(50)
        ->and(activityLogsPaginator($component))->toHaveCount(10);
});

test('the created column toggles the activity logs order', function () {
    $admin = createActivityLogsAdmin();
    Activity::query()->delete();

    $now = now();

    $this->travelTo($now->copy()->subDays(2)->setTime(10, 0));
    activity()->log('Oldest log');
    $this->travelTo($now->copy()->subDay()->setTime(10, 0));
    activity()->log('Middle log');
    $this->travelTo($now->copy()->setTime(10, 0));
    activity()->log('Newest log');
    $this->travelBack();

    $component = Livewire::actingAs($admin)->test(ActivityLogs::class);

    $descriptions = fn () => activityLogsPaginator($component)->getCollection()->pluck('description')->all();

    expect($component->get('createdSortDirection'))->toBe('desc')
        ->and($descriptions())->toBe(['Newest log', 'Middle log', 'Oldest log']);

    $component->call('sortByCreated')->assertSet('createdSortDirection', 'asc');

    expect($descriptions())->toBe(['Oldest log', 'Middle log', 'Newest log']);

    $component->call('sortByCreated')->assertSet('createdSortDirection', 'desc');

    expect($descriptions())->toBe(['Newest log', 'Middle log', 'Oldest log']);
});

test('sorting the activity logs resets pagination to the first page', function () {
    $admin = createActivityLogsAdmin();
    createLogEntries(25);

    $component = Livewire::actingAs($admin)->test(ActivityLogs::class);

    $component->call('gotoPage', 2)
        ->call('sortByCreated');

    expect(activityLogsPaginator($component)->currentPage())->toBe(1)
        ->and($component->get('createdSortDirection'))->toBe('asc');
});
