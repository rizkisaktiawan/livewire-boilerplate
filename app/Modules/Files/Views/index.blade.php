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

    <div class="space-y-3">
        <x-datatable>
            <x-slot:head>
                <tr>
                    <th class="px-6 py-3.5">{{ __('Name') }}</th>
                    <th class="px-6 py-3.5">{{ __('Uploaded by') }}</th>
                    <th class="px-6 py-3.5">{{ __('Size') }}</th>
                    <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
                </tr>
            </x-slot:head>

            @forelse ($attachments as $attachment)
                <x-datatable.row wire:key="attachment-{{ $attachment->id }}">
                    <td class="px-6 py-4">
                        <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $attachment->name }}</div>
                        <div class="text-zinc-500 text-[11px]">{{ $attachment->mime_type }}</div>
                    </td>
                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                        {{ $attachment->user?->name ?? __('System') }}
                    </td>
                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                        {{ number_format($attachment->size / 1024, 1) }} KB
                    </td>
                    <td class="px-6 py-4 text-end whitespace-nowrap">
                        <div class="flex justify-end gap-2">
                            <flux:button size="xs" variant="ghost" wire:click="download('{{ $attachment->id }}')">
                                {{ __('Download') }}
                            </flux:button>
                            <flux:button size="xs" variant="danger" wire:click="delete('{{ $attachment->id }}')"
                                wire:confirm="{{ __('Permanently delete “:name”? This cannot be undone.', ['name' => $attachment->name]) }}">
                                {{ __('Delete Permanently') }}
                            </flux:button>
                        </div>
                    </td>
                </x-datatable.row>
            @empty
                <x-datatable.empty :colspan="4" :label="__('No files uploaded yet.')" />
            @endforelse
        </x-datatable>

        {{ $attachments->links() }}
    </div>
</section>
