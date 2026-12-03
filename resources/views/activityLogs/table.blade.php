<x-datatable :paginator="$logs">
    <x-slot:head>
        <tr>
            <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
            <th class="px-6 py-3.5">{{ __('User') }}</th>
            <th class="px-6 py-3.5">{{ __('Action') }}</th>
            <th class="px-6 py-3.5">{{ __('Description') }}</th>
            <th class="px-6 py-3.5">{{ __('IP Address') }}</th>
            <th class="px-6 py-3.5">{{ __('Time') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($logs as $index => $log)
        <x-datatable.row>
            <x-datatable.row-number :paginator="$logs" :index="$index" />

            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                <flux:avatar :name="$log->user->name ?? 'System'" :initials="optional($log->user)->initials() ?? 'SYS'"
                    size="xs" />
                {{ optional($log->user)->name ?? __('System / Guest') }}
            </td>

            <td class="px-6 py-4">
                <flux:badge size="sm" variant="subtle">{{ $log->action }}</flux:badge>
            </td>

            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                {{ $log->description ?? '-' }}
            </td>

            <td class="px-6 py-4 font-mono text-zinc-500">
                {{ $log->ip_address ?? '-' }}
            </td>

            <td class="px-6 py-4 text-zinc-500 whitespace-nowrap">
                {{ $log->created_at?->diffForHumans() ?? '-' }}
            </td>

            <x-datatable.actions>
                <flux:menu.item icon="eye" wire:click="showDetails('{{ $log->id }}')">
                    {{ __('View Detail') }}
                </flux:menu.item>
            </x-datatable.actions>
        </x-datatable.row>
    @empty
        <x-datatable.empty :colspan="7" :search="$search"
            :label="$activeFilterCount > 0
                ? __('No activity logs match the current filters.')
                : __('No activity logs found.')"
            :filter-action="$activeFilterCount > 0 ? 'clearFilters' : null"
            :filter-label="$activeFilterCount > 0 ? __('Reset filters') : null" />
    @endforelse
</x-datatable>
