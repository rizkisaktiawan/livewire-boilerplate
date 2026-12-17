<?php

use App\Http\Controllers\HealthCheckController;
use App\Livewire\ActivityLogs;
use App\Livewire\Dashboard;
use App\Livewire\QueueMonitor;
use App\Livewire\User\Index;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/health', HealthCheckController::class)->name('health');
Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
        if (auth()->check()) {
            Setting::setMany(['locale' => $locale]);
        }
    }

    return redirect()->back();
})->name('locale.switch');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('activity-logs', ActivityLogs::class)->middleware('can:view-activity-logs')->name('activity-logs');
    Route::get('users', Index::class)->middleware('can:view-users')->name('users.index');
    Route::get('roles', App\Livewire\Role\Index::class)->middleware('can:view-roles')->name('roles.index');
    Route::get('departments', App\Livewire\Department\Index::class)->middleware('can:view-departments')->name('departments.index');
    Route::get('business-units', App\Livewire\BusinessUnit\Index::class)->middleware('can:view-business-units')->name('business-units.index');
    if (config('modules.files.enabled')) {
        Route::livewire('files', App\Modules\Files\Livewire\Index::class)->middleware('can:manage-files')->name('files.index');
    }
    Route::get('queue', QueueMonitor::class)->middleware('can:manage-queue')->name('queue.index');
});

require __DIR__.'/settings.php';
