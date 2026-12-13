<?php

use App\Livewire\Admin\Dashboard;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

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

/**
 * Create an admin user allowed to view the dashboard.
 *
 * @return User
 */
function createDashboardAdmin(): User
{
    $roles = createDashboardRoles();

    return User::factory()->create(['role_id' => $roles['Admin']->id]);
}

/**
 * Replace the activity log with the given number of successful login entries.
 *
 * @param  int  $count
 * @param  User  $causer
 * @return void
 */
function createDashboardLogins(int $count, User $causer): void
{
    Activity::query()->delete();

    for ($i = 1; $i <= $count; $i++) {
        activity('auth')->causedBy($causer)->event('login')->log("Login {$i}");
    }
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

test('the login attempts chart shows seven days by default', function () {
    $admin = createDashboardAdmin();

    $chart = Livewire::actingAs($admin)
        ->test(Dashboard::class)
        ->viewData('loginAttemptsChart');

    expect($chart['labels'])->toHaveCount(7)
        ->and($chart['datasets'])->toHaveCount(3)
        ->and($chart['datasets'][0]['label'])->toBe('Successful')
        ->and($chart['datasets'][1]['label'])->toBe('Failed')
        ->and($chart['datasets'][2]['label'])->toBe('Unique Users');
});

test('the dashboard login attempts chart counts daily logins, failures and unique users', function () {
    $admin = createDashboardAdmin();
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
        ->test(Dashboard::class)
        ->viewData('loginAttemptsChart');

    expect($chart['datasets'][0]['data'][4])->toBe(3)
        ->and($chart['datasets'][1]['data'][4])->toBe(1)
        ->and($chart['datasets'][2]['data'][4])->toBe(2)
        ->and(array_sum($chart['datasets'][0]['data']))->toBe(3)
        ->and(array_sum($chart['datasets'][1]['data']))->toBe(1)
        ->and(array_sum($chart['datasets'][2]['data']))->toBe(2);
});

test('changing the day range resizes the dashboard chart window', function () {
    $admin = createDashboardAdmin();
    createDashboardLogins(3, $admin);

    $component = Livewire::actingAs($admin)
        ->test(Dashboard::class)
        ->set('loginAttemptsDays', 30);

    $component->assertSet('loginAttemptsDays', 30);

    expect($component->viewData('loginAttemptsChart')['labels'])->toHaveCount(30);
});

test('middleware honors the allowed roles parameter', function (string $roleName, bool $allowed) {
    $roles = createDashboardRoles();
    $user = User::factory()->create(['role_id' => $roles[$roleName]->id]);

    Route::middleware(['auth', 'role:Admin'])->get('/_test/admin-only', fn () => 'ok');

    $response = $this->actingAs($user)->get('/_test/admin-only');

    $allowed ? $response->assertOk() : $response->assertRedirect(route('home'));
})->with([
    ['Admin', true],
    ['Staff', false],
]);
