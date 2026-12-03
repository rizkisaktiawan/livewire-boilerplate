<section class="w-full space-y-6">
    <x-modules.header :title="__('Queue Monitor')" :description="__('Failed jobs and retry controls.')">
        @if ($jobs->isNotEmpty())
            <flux:button variant="danger" size="sm" wire:click="flush"
                wire:confirm="{{ __('Remove every failed job?') }}">
                {{ __('Flush all') }}
            </flux:button>
        @endif
    </x-modules.header>

    <x-modules.flash />

    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-xs uppercase tracking-wider text-zinc-500">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('Queue') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('Failed at') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('Exception') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($jobs as $job)
                    <tr wire:key="failed-job-{{ $job->uuid }}">
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $job->queue }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $job->failed_at }}</td>
                        <td class="px-4 py-3 max-w-md truncate text-xs text-zinc-500" title="{{ $job->exception }}">
                            {{ \Illuminate\Support\Str::before($job->exception, "\n") }}
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="flex justify-end gap-2">
                                <flux:button size="xs" variant="primary" wire:click="retry('{{ $job->uuid }}')">
                                    {{ __('Retry') }}
                                </flux:button>
                                <flux:button size="xs" variant="ghost" wire:click="forget('{{ $job->uuid }}')"
                                    wire:confirm="{{ __('Remove this failed job?') }}">
                                    {{ __('Forget') }}
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500">{{ __('No failed jobs.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $jobs->links() }}
</section>
