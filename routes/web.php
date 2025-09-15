<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', App\Livewire\Welcome::class)->name('home');

// Dashboard Admin
Route::get('/Login', App\Livewire\Admin\Login::class)->name('login');
Route::get('/Register', App\Livewire\Admin\Login::class)->name('register');
Route::get('/Admin', App\Livewire\Admin\Dashboard::class)->name('Admin')->middleware('auth');

Route::get('/Logout', function () {
    Auth::logout();
    return redirect('/');
});
