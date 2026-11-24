@props(['dept', 'level' => 0])

<div class="space-y-3 {{ $level > 0 ? 'ml-6 sm:ml-8 pl-4 border-l-2 border-zinc-200 dark:border-zinc-800 mt-3' : '' }}">
    <div
        class="group flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-xl border border-zinc-200/80 dark:border-zinc-800 bg-gradient-to-r from-zinc-50/50 to-white dark:from-zinc-900/50 dark:to-zinc-900 hover:border-zinc-300 dark:hover:border-zinc-700 shadow-2xs hover:shadow-xs transition gap-4">
        <div class="flex items-start gap-3">
            <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 shrink-0 mt-0.5">
                @if ($level === 0)
                    <flux:icon.building-office-2 class="size-5 text-indigo-500" />
                @else
                    <flux:icon.folder class="size-4 text-zinc-500" />
                @endif
            </div>
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">{{ $dept->name }}</span>
                    @if ($level === 0)
                        <flux:badge size="xs" variant="primary">{{ __('Root Department') }}</flux:badge>
                    @else
                        <flux:badge size="xs" variant="subtle">{{ __('Level') }} {{ $level + 1 }}</flux:badge>
                    @endif
                </div>
                @if ($dept->description)
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $dept->description }}</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3 self-end sm:self-center shrink-0">
            <flux:badge size="sm" variant="subtle" icon="users">
                {{ $dept->users()->count() }} {{ __('users') }}
            </flux:badge>
            <div class="flex items-center gap-1">
                <flux:button size="sm" variant="ghost" icon="pencil-square"
                    :disabled="!auth()->user()->can('edit-departments')" wire:click="openModal('{{ $dept->id }}')"
                    title="{{ __('Edit') }}" />
                <flux:button size="sm" variant="ghost" icon="trash" class="text-rose-600 hover:text-rose-500"
                    :disabled="!auth()->user()->can('delete-departments')"
                    wire:click="confirmDelete('{{ $dept->id }}')" title="{{ __('Delete') }}" />
            </div>
        </div>
    </div>

    @if ($dept->children && $dept->children->isNotEmpty())
        <div class="space-y-3">
            @foreach ($dept->children as $child)
                @include('department.tree-node', ['dept' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
