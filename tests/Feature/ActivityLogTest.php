<?php

use App\Livewire\Auth\Login;
use App\Models\User;
use App\Models\UserRole;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

/**
 * Create the three application roles for the activity log tests.
 *
 * @return array{Admin: UserRole, Staff: UserRole, Client: UserRole}
 */
function activityLogRoles(): array
{
    return [
        'Admin' => UserRole::create(['role' => 'Admin']),
        'Staff' => UserRole::create(['role' => 'Staff']),
        'Client' => UserRole::create(['role' => 'Client']),
    ];
}

test('a successful login is logged', function () {
    $roles = activityLogRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles['Admin']->id,
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login');

    $activity = Activity::query()
        ->where('log_name', 'auth')
        ->where('event', 'login')
        ->where('causer_id', $user->id)
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->causer->is($user))->toBeTrue()
        ->and($activity->properties->get('ip'))->not->toBeNull();
});

test('a failed login attempt is logged without the password', function () {
    $roles = activityLogRoles();
    $user = User::factory()->create([
        'password' => 'password',
        'role_id' => $roles['Admin']->id,
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login');

    $activity = Activity::query()
        ->where('log_name', 'auth')
        ->where('event', 'failed_login')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->properties->get('email'))->toBe($user->email)
        ->and($activity->properties->has('password'))->toBeFalse()
        ->and($activity->properties->toJson())->not->toContain('wrong-password');
});

test('a logout is logged', function () {
    $roles = activityLogRoles();
    $user = User::factory()->create(['role_id' => $roles['Admin']->id]);

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    expect(Activity::query()->where('event', 'logout')->where('causer_id', $user->id)->exists())
        ->toBeTrue();
});

test('the latest login relationship ignores newer non-login activity', function () {
    $roles = activityLogRoles();
    $user = User::factory()->create(['role_id' => $roles['Staff']->id]);

    activity('auth')->causedBy($user)->event('login')->log('Logged in');
    $latestLogin = activity('auth')->causedBy($user)->event('login')->log('Logged in');

    $user->update(['name' => 'Renamed Staff']);

    expect($user->fresh()->latestLogin->is($latestLogin))->toBeTrue();
});

test('user account changes are logged without the password', function () {
    $roles = activityLogRoles();
    $user = User::factory()->create([
        'name' => 'Original Name',
        'role_id' => $roles['Admin']->id,
    ]);

    $user->update(['name' => 'Updated Name', 'password' => 'new-password']);

    $activity = Activity::query()
        ->where('log_name', 'user')
        ->where('event', 'updated')
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->subject->is($user))->toBeTrue()
        ->and($activity->properties->get('attributes'))->toHaveKey('name')
        ->and($activity->properties->get('attributes'))->not->toHaveKey('password')
        ->and($activity->properties->get('old'))->toHaveKey('name');
});

test('a password change is logged without the password hash', function () {
    $roles = activityLogRoles();
    $user = User::factory()->create(['role_id' => $roles['Admin']->id]);
    $originalHash = $user->password;

    $user->update(['password' => 'new-password']);

    $activity = Activity::query()
        ->where('log_name', 'user')
        ->where('event', 'updated')
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->properties->get('attributes'))->not->toHaveKey('password')
        ->and($activity->properties->toJson())->not->toContain($originalHash)
        ->and($activity->properties->toJson())->not->toContain('$2y$');
});
