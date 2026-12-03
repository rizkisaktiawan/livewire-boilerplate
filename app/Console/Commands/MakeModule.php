<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeModule extends Command
{
    protected $signature = 'make:module {name : The module name, e.g. Reports}';

    protected $description = 'Scaffold a module under app/Modules with a Livewire index page';

    public function handle(Filesystem $files): int
    {
        $name = Str::studly($this->argument('name'));
        $base = app_path('Modules/'.$name);

        if ($files->isDirectory($base)) {
            $this->components->error("Module [{$name}] already exists.");

            return self::FAILURE;
        }

        $files->makeDirectory($base.'/Livewire', 0755, true);
        $files->makeDirectory($base.'/Models', 0755, true);
        $files->makeDirectory($base.'/Views', 0755, true);

        $files->put($base.'/Livewire/Index.php', $this->componentStub($name));
        $files->put($base.'/Views/index.blade.php', $this->viewStub($name));

        $this->components->info("Module [{$name}] created.");
        $this->components->warn('Add a route in routes/web.php and a permission in RolePermissionSeeder.');

        return self::SUCCESS;
    }

    protected function componentStub(string $name): string
    {
        $view = Str::lower($name).'::index';

        return <<<PHP
<?php

namespace App\Modules\\{$name}\\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('{$name}')]
class Index extends Component
{
    public function render(): View
    {
        return view('{$view}');
    }
}
PHP;
    }

    protected function viewStub(string $name): string
    {
        return <<<BLADE
<section class="w-full space-y-6">
    <x-modules.header :title="__('{$name}')" :description="__('{$name} module.')" />
</section>
BLADE;
    }
}
