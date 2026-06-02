<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::redirect('dashboard', 'tasks');


    Route::resource('tasks', \App\Http\Controllers\TaskController::class);
});

require __DIR__.'/settings.php';
