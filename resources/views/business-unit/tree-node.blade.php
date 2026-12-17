@props(['unit', 'level' => 0])

@php
    $hasChildren = $unit->children->isNotEmpty();
    $isTrashed = $unit->trashed();
    $expanded = filled($search) || ! in_array($unit->id, $collapsed, true);
    $childrenId = 'tree-children-'.$unit->id;
@endphp

<li role="treeitem" aria-level="{{ $level + 1 }}" @if ($hasChildren) aria-expanded="{{ $expanded ? 'true' : 'false' }}" @endif class="relative">
    <div
        class="group flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4 p-3 sm:p-4 rounded-xl border border-zinc-200/80 dark:border-zinc-800 bg-gradient-to-r from-zinc-50/50 to-white dark:from-zinc-900/50 dark:to-zinc-900 hover:border-zinc-300 dark:hover:border-zinc-700 shadow-2xs hover:shadow-xs transition">

        <div class="flex items-start gap-2 sm:gap-3 min-w-0">
            @if ($hasChildren)
                <button type="button" wire:click="toggleNode('{{ $unit->id }}')"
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
                    <span class="font-semibold text-sm text-zinc-900 dark:text-zinc-100 break-words">{{ $unit->name }}</span>
                    @if ($unit->code)
                        <flux:badge size="xs" variant="subtle">{{ $unit->code }}</flux:badge>
                    @endif
                    @if ($level === 0)
                        <flux:badge size="xs" variant="primary">{{ __('Root') }}</flux:badge>
                    @else
                        <flux:badge size="xs" variant="subtle">{{ __('Sub-unit') }}</flux:badge>
                    @endif
                    @if ($hasChildren)
                        <flux:badge size="xs" variant="subtle">
                            {{ trans_choice(':count child|:count children', $unit->children->count()) }}
                        </flux:badge>
                    @endif
                    @if ($isTrashed)
                        <flux:badge size="xs" variant="subtle" class="text-rose-600 dark:text-rose-400">
                            {{ __('Trashed') }}
                        </flux:badge>
                    @endif
                </div>
                @if ($unit->description)
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2">{{ $unit->description }}</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 self-stretch sm:self-center justify-between sm:justify-end shrink-0">
            <div class="flex items-center gap-1">
                @if ($isTrashed)
                    <flux:button size="sm" variant="ghost" icon="arrow-uturn-left"
                        class="text-emerald-600 hover:text-emerald-500"
                        :disabled="!auth()->user()->can('delete-business-units')"
                        wire:click="confirmRestore('{{ $unit->id }}')"
                        title="{{ __('Restore') }}" aria-label="{{ __('Restore') }}" />
                    <flux:button size="sm" variant="ghost" icon="trash" class="text-rose-600 hover:text-rose-500"
                        :disabled="!auth()->user()->can('delete-business-units')"
                        wire:click="confirmForceDelete('{{ $unit->id }}')"
                        title="{{ __('Delete Permanently') }}" aria-label="{{ __('Delete Permanently') }}" />
                @else
                    <flux:button size="sm" variant="ghost" icon="pencil-square"
                        :disabled="!auth()->user()->can('edit-business-units')" wire:click="openModal('{{ $unit->id }}')"
                        title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}" />
                    <flux:button size="sm" variant="ghost" icon="trash" class="text-rose-600 hover:text-rose-500"
                        :disabled="!auth()->user()->can('delete-business-units')"
                        wire:click="deleteConfirmed('{{ $unit->id }}')"
                        title="{{ __('Move to Trash') }}" aria-label="{{ __('Move to Trash') }}" />
                @endif
            </div>
        </div>
    </div>

    @if ($hasChildren && $expanded)
        <ul id="{{ $childrenId }}" role="group" class="ps-6 sm:ps-8 mt-3 space-y-3 border-s-2 border-zinc-200 dark:border-zinc-800">
            @foreach ($unit->children as $child)
                @include('business-unit.tree-node', ['unit' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li>
