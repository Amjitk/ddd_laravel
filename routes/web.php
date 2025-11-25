<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', [App\Application\Controllers\UserUIController::class, 'index'])->name('users.ui');

