<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Livewire\Livewire;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Register a view namespace (e.g. "files::index") for every module.
     */
    public function boot(): void
    {
        $modulesPath = app_path('Modules');

        if (! File::isDirectory($modulesPath)) {
            return;
        }

        foreach (File::directories($modulesPath) as $modulePath) {
            $moduleName = basename($modulePath);
            $lowerName = Str::lower($moduleName);

            $viewsPath = $modulePath.'/Views';

            if (File::isDirectory($viewsPath)) {
                $this->loadViewsFrom($viewsPath, $lowerName);
            }

            $livewirePath = $modulePath.'/Livewire';

            if (File::isDirectory($livewirePath)) {
                Livewire::addNamespace(
                    namespace: $lowerName,
                    classNamespace: "App\\Modules\\{$moduleName}\\Livewire",
                    classPath: $livewirePath,
                    classViewPath: $viewsPath
                );
            }
        }
    }
}
