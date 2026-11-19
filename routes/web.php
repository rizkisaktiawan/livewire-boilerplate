<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('activity-logs', App\Livewire\ActivityLogs::class)->name('activity-logs');
});

require __DIR__.'/settings.php';
