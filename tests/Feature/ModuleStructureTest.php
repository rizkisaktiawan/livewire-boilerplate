<?php

use Illuminate\Support\Facades\File;

afterEach(function () {
    File::deleteDirectory(app_path('Modules/TestModule'));
});

test('make:module scaffolds a module with a livewire component and view', function () {
    $this->artisan('make:module', ['name' => 'TestModule'])
        ->assertSuccessful();

    expect(app_path('Modules/TestModule/Livewire/Index.php'))->toBeFile()
        ->and(app_path('Modules/TestModule/Views/index.blade.php'))->toBeFile()
        ->and(File::get(app_path('Modules/TestModule/Livewire/Index.php')))
        ->toContain('namespace App\Modules\TestModule\Livewire;')
        ->and(File::get(app_path('Modules/TestModule/Livewire/Index.php')))
        ->toContain("view('testmodule::index')");
});

test('make:module refuses to overwrite an existing module', function () {
    $this->artisan('make:module', ['name' => 'TestModule'])->assertSuccessful();
    $this->artisan('make:module', ['name' => 'TestModule'])->assertFailed();
});
