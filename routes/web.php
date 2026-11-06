<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Home;

Route::get('/', Home::class)->name('home');
Route::get('/login', Login::class)->middleware('guest')->name('login');

Route::get('/hello', function () {
    return view('hello');
});
