<flux:dropdown position="bottom" align="start">
    <button type="button"
        class="group flex items-center rounded-xl p-1.5 transition-colors duration-150 ease-in-out hover:bg-zinc-800/5 dark:hover:bg-white/10 data-open:bg-zinc-800/5 dark:data-open:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-400 dark:focus-visible:ring-zinc-600 [ui-dropdown>&]:w-full w-full"
        data-test="sidebar-menu-button">
        <div class="shrink-0">
            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" size="sm" />
        </div>
        <div class="grid flex-1 text-start text-xs leading-tight mx-2.5 truncate">
            <span class="font-medium text-zinc-800 dark:text-zinc-200 truncate">{{ auth()->user()->name }}</span>
            <span class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate">
                {{ auth()->user()->roles->pluck('name')->join(', ') ?: __('User') }}
            </span>
        </div>
        <div
            class="shrink-0 ms-auto size-6 flex justify-center items-center text-zinc-400 dark:text-zinc-500 group-hover:text-zinc-600 dark:group-hover:text-zinc-300 transition-colors">
            <flux:icon icon="chevrons-up-down" variant="micro" />
        </div>
    </button>

    <flux:menu class="w-64">
        <div class="flex items-center gap-3 px-2 py-2 text-start text-sm">
            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />
            <div class="grid flex-1 text-start text-sm leading-tight truncate">
                <flux:heading class="truncate font-semibold">{{ auth()->user()->name }}</flux:heading>
                <flux:text class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ auth()->user()->email }}
                </flux:text>
            </div>
        </div>

        <flux:menu.separator />

        <div class="px-3 py-2">
            <flux:field variant="inline" class="cursor-pointer flex items-center justify-between">
                <flux:label class="text-xs font-medium text-zinc-700 dark:text-zinc-300 select-none">
                    {{ __('Dark Mode') }}</flux:label>
                <flux:switch x-bind:checked="$flux.appearance === 'dark'"
                    x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" />
            </flux:field>
        </div>

        <flux:menu.separator />

        <flux:menu.radio.group>
            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                {{ __('Settings') }}
            </flux:menu.item>
            <flux:modal.trigger name="confirm-logout">
                <flux:menu.item as="button" type="button" icon="arrow-right-start-on-rectangle"
                    class="w-full cursor-pointer text-red-600 dark:text-red-400 focus:text-red-700 dark:focus:text-red-300"
                    data-test="logout-button">
                    {{ __('Log out') }}
                </flux:menu.item>
            </flux:modal.trigger>
        </flux:menu.radio.group>
    </flux:menu>
</flux:dropdown>
