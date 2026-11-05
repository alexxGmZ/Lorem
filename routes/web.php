<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;

Route::get('/', Home::class);

Route::get('/hello', function () {
    return view('hello');
});
