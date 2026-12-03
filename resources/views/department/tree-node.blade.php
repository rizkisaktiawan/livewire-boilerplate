@props(['dept', 'level' => 0])

@php
    $hasChildren = $dept->children->isNotEmpty();
    $isTrashed = $trashedFilter === 'only';
    $expanded = filled($search) || ! in_array($dept->id, $collapsed, true);
    $childrenId = 'tree-children-'.$dept->id;

    $name = e($dept->name);
    if (filled($search)) {
        $name = preg_replace(
            '/('.preg_quote(e($search), '/').')/iu',
            '<mark class="rounded bg-amber-200/70 px-0.5 text-inherit dark:bg-amber-300/30">$1</mark>',
            $name
        ) ?? $name;
    }
@endphp

<li role="treeitem" aria-level="{{ $level + 1 }}" @if ($hasChildren) aria-expanded="{{ $expanded ? 'true' : 'false' }}" @endif class="relative">
    <div
        class="group flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4 p-3 sm:p-4 rounded-xl border border-zinc-200/80 dark:border-zinc-800 bg-gradient-to-r from-zinc-50/50 to-white dark:from-zinc-900/50 dark:to-zinc-900 hover:border-zinc-300 dark:hover:border-zinc-700 shadow-2xs hover:shadow-xs transition">

        <div class="flex items-start gap-2 sm:gap-3 min-w-0">
            @if ($hasChildren)
                <button type="button" wire:click="toggleNode('{{ $dept->id }}')"
                    aria-expanded="{{ $expanded ? 'true' : 'false' }}"
                    @if ($expanded) aria-controls="{{ $childrenId }}" @endif
                    title="{{ $expanded ? __('Collapse branch') : __('Expand branch') }}"
                    class="mt-0.5 shrink-0 inline-flex items-center justify-center size-6 rounded-md text-zinc-500 dark:text-zinc-400 transition hover:bg-zinc-200/70 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-zinc-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                    <flux:icon.chevron-down class="size-4 transition-transform {{ $expanded ? '' : '-rotate-90' }}" />
                    <span class="sr-only">{{ $expanded ? __('Collapse branch') : __('Expand branch') }}</span>
                </button>
            @else
                <span class="mt-0.5 size-6 shrink-0" aria-hidden="true"></span>
            @endif

            <div class="p-1.5 sm:p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 shrink-0">
                @if ($level === 0)
                    <flux:icon.building-office-2 class="size-5 text-indigo-500" />
                @else
                    <flux:icon.folder class="size-4 text-zinc-500" />
                @endif
            </div>

            <div class="min-w-0 space-y-0.5">
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="font-semibold text-sm text-zinc-900 dark:text-zinc-100 break-words">{!! $name !!}</span>
                    @if ($level === 0)
                        <flux:badge size="xs" variant="primary">{{ __('Root') }}</flux:badge>
                    @else
                        <flux:badge size="xs" variant="subtle">{{ __('Sub-department') }}</flux:badge>
                    @endif
                    @if ($hasChildren)
                        <flux:badge size="xs" variant="subtle">
                            {{ trans_choice(':count child|:count children', $dept->children->count()) }}
                        </flux:badge>
                    @endif
                    @if ($isTrashed)
                        <flux:badge size="xs" variant="subtle" class="text-rose-600 dark:text-rose-400">
                            {{ __('Trashed') }}
                        </flux:badge>
                    @endif
                </div>
                @if ($dept->description)
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2">{{ $dept->description }}</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 self-stretch sm:self-center justify-between sm:justify-end shrink-0">
            <flux:badge size="sm" variant="subtle" icon="users">
                {{ trans_choice(':count user|:count users', $dept->users_count) }}
            </flux:badge>

            <div class="flex items-center gap-1">
                @if ($isTrashed)
                    <flux:button size="sm" variant="ghost" icon="arrow-uturn-left"
                        class="text-emerald-600 hover:text-emerald-500"
                        :disabled="!auth()->user()->can('delete-departments')"
                        wire:click="confirmRestore('{{ $dept->id }}')"
                        title="{{ __('Restore') }}" aria-label="{{ __('Restore') }}" />
                    <flux:button size="sm" variant="ghost" icon="trash" class="text-rose-600 hover:text-rose-500"
                        :disabled="!auth()->user()->can('delete-departments')"
                        wire:click="confirmForceDelete('{{ $dept->id }}')"
                        title="{{ __('Delete Permanently') }}" aria-label="{{ __('Delete Permanently') }}" />
                @else
                    <flux:button size="sm" variant="ghost" icon="pencil-square"
                        :disabled="!auth()->user()->can('edit-departments')" wire:click="openModal('{{ $dept->id }}')"
                        title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}" />
                    <flux:button size="sm" variant="ghost" icon="trash" class="text-rose-600 hover:text-rose-500"
                        :disabled="!auth()->user()->can('delete-departments')"
                        wire:click="confirmDelete('{{ $dept->id }}')"
                        title="{{ __('Move to Trash') }}" aria-label="{{ __('Move to Trash') }}" />
                @endif
            </div>
        </div>
    </div>

    @if ($hasChildren && $expanded)
        <ul id="{{ $childrenId }}" role="group"
            class="mt-2 ml-2 sm:ml-3 space-y-2 border-l-2 border-zinc-200 pl-3 dark:border-zinc-700 sm:pl-4">
            @foreach ($dept->children as $child)
                @include('department.tree-node', ['dept' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li>
