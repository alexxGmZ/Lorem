<?php

use App\Livewire\Admin\ActivityLogs;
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
