<section class="w-full space-y-6">
    <x-modules.header :title="__('Queue Monitor')" :description="__('Failed jobs and retry controls.')">
        @if ($jobs->isNotEmpty())
            <flux:button variant="danger" size="sm" wire:click="flush"
                wire:confirm="{{ __('Permanently remove every failed job? They cannot be retried afterwards.') }}">
                {{ __('Flush all') }}
            </flux:button>
        @endif
    </x-modules.header>

    <x-modules.flash />

    <x-datatable :paginator="$jobs" :page-sizes="[15, 25, 50, 100]">
        <x-slot:head>
            <tr>
                <th class="px-6 py-3.5">{{ __('Queue') }}</th>
                <th class="px-6 py-3.5">{{ __('Failed at') }}</th>
                <th class="px-6 py-3.5">{{ __('Exception') }}</th>
                <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
            </tr>
        </x-slot:head>

        @forelse ($jobs as $job)
            <x-datatable.row wire:key="failed-job-{{ $job->uuid }}">
                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">{{ $job->queue }}</td>
                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">{{ $job->failed_at }}</td>
                <td class="px-6 py-4 max-w-md truncate text-zinc-500" title="{{ $job->exception }}">
                    {{ \Illuminate\Support\Str::before($job->exception, "\n") }}
                </td>
                <td class="px-6 py-4 text-end whitespace-nowrap">
                    <div class="flex justify-end gap-2">
                        <flux:button size="xs" variant="primary" wire:click="retry('{{ $job->uuid }}')">
                            {{ __('Retry') }}
                        </flux:button>
                        <flux:button size="xs" variant="ghost" wire:click="forget('{{ $job->uuid }}')"
                            wire:confirm="{{ __('Permanently remove this failed job? It cannot be retried afterwards.') }}">
                            {{ __('Forget') }}
                        </flux:button>
                    </div>
                </td>
            </x-datatable.row>
        @empty
            <x-datatable.empty :colspan="4" :label="__('No failed jobs.')" />
        @endforelse
    </x-datatable>
</section>
