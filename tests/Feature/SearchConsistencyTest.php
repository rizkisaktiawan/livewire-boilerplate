<?php

use App\Livewire\ActivityLogs;
use App\Livewire\Department\Index as DepartmentIndex;
use App\Livewire\Role\Index as RoleIndex;
use App\Livewire\User\Index as UserIndex;
use Livewire\Livewire;

dataset('searchable modules', [
    'users' => [UserIndex::class, 'Search users...'],
    'roles' => [RoleIndex::class, 'Search roles...'],
    'departments' => [DepartmentIndex::class, 'Search departments...'],
    'activity logs' => [ActivityLogs::class, 'Search activity logs...'],
]);

it('renders the shared search toolbar on every module', function (string $component, string $placeholder) {
    actingAsAdmin();

    $html = Livewire::test($component)->html();

    expect($html)
        ->toContain('data-modules-toolbar')
        ->toContain('wire:model.live.debounce.300ms="search"')
        ->toContain('role="searchbox"')
        ->toContain('enterkeyhint="search"')
        ->toContain('aria-label="'.$placeholder.'"')
        ->toContain('data-flux-clear-button');
})->with('searchable modules');

it('renders the same active/trash switch on every soft deletable module', function (string $component) {
    actingAsAdmin();

    $html = Livewire::test($component)->html();

    expect($html)
        ->toContain('aria-label="Status filter"')
        ->toContain('aria-pressed="true"')
        ->toContain('aria-pressed="false"')
        ->toContain('wire:click="showActive"')
        ->toContain('wire:click="showTrashed"');
})->with([
    'users' => [UserIndex::class],
    'roles' => [RoleIndex::class],
    'departments' => [DepartmentIndex::class],
]);

it('does not render a trash switch on modules without soft deletes', function () {
    actingAsAdmin();

    expect(Livewire::test(ActivityLogs::class)->html())
        ->not->toContain('aria-label="Status filter"');
});

it('marks the active filter with aria-pressed in the shared switch', function () {
    actingAsAdmin();

    $component = Livewire::test(UserIndex::class);
    $activePressed = fn (string $html) => substr_count($html, 'aria-pressed="true"');

    expect($activePressed($component->html()))->toBe(1);

    $component->call('showTrashed');

    expect($activePressed($component->html()))->toBe(1);
});

it('offers the same clear search action when a search matches nothing', function (string $component) {
    actingAsAdmin();

    $html = html_entity_decode(
        Livewire::test($component)->set('search', 'zzz-no-such-record')->html()
    );

    expect($html)
        ->toContain('No results for "zzz-no-such-record"')
        ->toContain('wire:click="clearSearch"');

    Livewire::test($component)
        ->set('search', 'zzz-no-such-record')
        ->call('clearSearch')
        ->assertSet('search', '');
})->with('searchable modules');

it('offers the clear search action in the department tree view', function () {
    actingAsAdmin();

    $html = html_entity_decode(
        Livewire::test(DepartmentIndex::class)->call('showTree')->set('search', 'zzz-no-such-record')->html()
    );

    expect($html)
        ->toContain('No results for "zzz-no-such-record"')
        ->toContain('wire:click="clearSearch"');
});
