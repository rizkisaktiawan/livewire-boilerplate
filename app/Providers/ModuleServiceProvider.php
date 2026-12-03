<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
            $viewsPath = $modulePath.'/Views';

            if (! File::isDirectory($viewsPath)) {
                continue;
            }

            $this->loadViewsFrom($viewsPath, Str::lower(basename($modulePath)));
        }
    }
}
