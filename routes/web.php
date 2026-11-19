<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('activity-logs', App\Livewire\ActivityLogs::class)->name('activity-logs');
    Route::get('users', App\Livewire\User\Index::class)->name('users.index');
    Route::get('roles', App\Livewire\Role\Index::class)->name('roles.index');
    Route::get('departments', App\Livewire\Department\Index::class)->name('departments.index');
});

require __DIR__.'/settings.php';
