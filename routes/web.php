<?php

use App\Http\Controllers\HealthCheckController;
use App\Livewire\ActivityLogs;
use App\Livewire\Dashboard;
use App\Livewire\User\Index;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/health', HealthCheckController::class)->name('health');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('activity-logs', ActivityLogs::class)->middleware('can:view-activity-logs')->name('activity-logs');
    Route::get('users', Index::class)->middleware('can:view-users')->name('users.index');
    Route::get('roles', App\Livewire\Role\Index::class)->middleware('can:view-roles')->name('roles.index');
    Route::get('departments', App\Livewire\Department\Index::class)->middleware('can:view-departments')->name('departments.index');
});

require __DIR__.'/settings.php';
