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
        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
            <td class="px-4 py-4 text-zinc-500">
                {{ $logs->firstItem() + $index }}
            </td>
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
            <td class="px-6 py-4 text-end whitespace-nowrap">
                <flux:dropdown align="end">
                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />

                    <flux:menu>
                        <flux:menu.item icon="eye" wire:click="showDetails('{{ $log->id }}')">
                            {{ __('View Detail') }}
                        </flux:menu.item>
                    </flux:menu>
                </flux:dropdown>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="px-6 py-12 text-center text-zinc-500">
                <x-modules.no-results :search="$search" :label="__('No activity logs found.')" />
            </td>
        </tr>
    @endforelse
</x-datatable>
