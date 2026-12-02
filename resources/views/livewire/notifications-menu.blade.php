<div>
    <flux:dropdown position="bottom" align="end">
        <button type="button" class="relative rounded-lg p-2 text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-400" data-test="notifications-trigger">
            <flux:icon icon="bell" variant="mini" />
            @if ($this->unreadCount > 0)
                <span class="absolute right-1 top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">
                    {{ $this->unreadCount > 99 ? '99+' : $this->unreadCount }}
                </span>
            @endif
        </button>

        <flux:menu class="w-80">
            <div class="flex items-center justify-between px-3 py-2">
                <flux:heading class="text-sm font-semibold">{{ __('Notifications') }}</flux:heading>
                @if ($this->unreadCount > 0)
                    <button type="button" wire:click="markAllAsRead" class="text-xs text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300">
                        {{ __('Mark all as read') }}
                    </button>
                @endif
            </div>

            <flux:menu.separator />

            <div class="max-h-72 overflow-y-auto">
                @forelse ($this->notifications as $notification)
                    <div class="flex items-start gap-3 px-3 py-2 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 {{ $notification->read() ? 'opacity-70' : '' }}">
                        <div class="mt-0.5 shrink-0">
                            <flux:icon icon="{{ data_get($notification->data, 'icon', 'information-circle') }}" variant="micro" class="text-zinc-400" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                {{ data_get($notification->data, 'title', __('Notification')) }}
                            </div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ data_get($notification->data, 'body', '') }}
                            </div>
                            <div class="mt-1 text-[10px] text-zinc-400">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if ($notification->unread())
                            <button type="button" wire:click="markAsRead('{{ $notification->id }}')" class="shrink-0 text-xs text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300">
                                {{ __('Read') }}
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="px-3 py-6 text-center text-sm text-zinc-500 dark:text-zinc-400">
                        {{ __('No notifications yet.') }}
                    </div>
                @endforelse
            </div>
        </flux:menu>
    </flux:dropdown>
</div>
