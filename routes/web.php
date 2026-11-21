<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Auth\Login;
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
Route::get('/client/profile', ProfileView::class)->middleware('auth')->name('client.profile');
Route::get('/admin/dashboard', Dashboard::class)
    ->middleware(['auth', 'role:Admin|Staff'])
    ->name('admin.dashboard');

Route::get('/hello', function () {
    return view('hello');
});
