<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('ccr.index')
        : view('auth.login');
});

Route::get('/login', function () {
    return auth()->check()
        ? redirect()->route('ccr.index')
        : view('auth.login');
})->name('login');

Route::post('/login', Login::class)
    ->middleware('throttle:login')
    ->name('login.store');

Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');

Route::get('/ccr', fn () => view('ccr.home'))
    ->middleware(['auth', 'ccr2.access'])
    ->name('ccr.index');

Route::get('/ccr/admin', fn () => view('ccr.admin'))
    ->middleware(['auth', 'ccr2.access', 'ccr2.admin'])
    ->name('ccr.admin');
