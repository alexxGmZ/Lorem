<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Admin\ActivityLogs;
use App\Livewire\Admin\ClientAccounts;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Posts;
use App\Livewire\Admin\StaffAccounts;
use App\Livewire\Auth\Login;
use App\Livewire\Client\Posts as ClientPosts;
use App\Livewire\Client\ProfileView;
use App\Livewire\Home;

Route::get('/', Home::class)->name('home');
Route::get('/login', Login::class)->middleware('guest')->name('login');
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::get('/client/profile', ProfileView::class)
    ->middleware(['auth', 'role:Client'])
    ->name('client.profile');
Route::get('/client/posts', ClientPosts::class)
    ->middleware(['auth', 'role:Client'])
    ->name('client.posts');

Route::get('/admin/dashboard', Dashboard::class)
    ->middleware(['auth', 'role:Admin|Staff'])
    ->name('admin.dashboard');
Route::get('/admin/posts', Posts::class)
    ->middleware(['auth', 'role:Admin|Staff'])
    ->name('admin.posts');
Route::get('/admin/client-accounts', ClientAccounts::class)
    ->middleware(['auth', 'role:Admin|Staff'])
    ->name('admin.client-accounts');
Route::get('/admin/staff-accounts', StaffAccounts::class)
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.staff-accounts');
Route::get('/admin/logs', ActivityLogs::class)
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.logs');

Route::get('/hello', function () {
    return view('hello');
});
