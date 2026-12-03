<section class="w-full space-y-6">
    <x-modules.header :title="__('Files')" :description="__('Shared documents and uploads.')" />

    <x-modules.flash />

    <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm">
        <form wire:submit="upload" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <flux:input type="file" wire:model="file" :label="__('Upload a file')" />
                <flux:error name="file" />
            </div>
            <flux:button type="submit" variant="primary" size="sm">{{ __('Upload') }}</flux:button>
        </form>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-xs uppercase tracking-wider text-zinc-500">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('Uploaded by') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('Size') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($attachments as $attachment)
                    <tr wire:key="attachment-{{ $attachment->id }}">
                        <td class="px-4 py-3">
                            <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $attachment->name }}</div>
                            <div class="text-xs text-zinc-500">{{ $attachment->mime_type }}</div>
                        </td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $attachment->user?->name ?? __('System') }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ number_format($attachment->size / 1024, 1) }} KB</td>
                        <td class="px-4 py-3 text-end">
                            <div class="flex justify-end gap-2">
                                <flux:button size="xs" variant="ghost" wire:click="download('{{ $attachment->id }}')">
                                    {{ __('Download') }}
                                </flux:button>
                                <flux:button size="xs" variant="danger" wire:click="delete('{{ $attachment->id }}')"
                                    wire:confirm="{{ __('Delete this file?') }}">
                                    {{ __('Delete') }}
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500">{{ __('No files uploaded yet.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $attachments->links() }}
</section>
