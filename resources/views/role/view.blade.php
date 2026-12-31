<flux:modal wire:model="showViewModal" class="w-full max-w-2xl">
    <div class="space-y-5">
        <div class="space-y-1">
            <flux:heading size="lg">{{ __('Role Details') }}</flux:heading>

            @if ($viewingRole)
                <div class="flex items-center gap-2">
                    <flux:text class="font-medium">{{ $viewingRole->name }}</flux:text>
                    <flux:badge size="sm" color="zinc">
                        {{ $viewingRole->permissions->count() }} / {{ $totalPermissions }} {{ __('permissions') }}
                    </flux:badge>
                </div>
            @endif
        </div>

        @if ($viewingRole)
            @if (filled($viewingRole->description))
                <flux:text>{{ $viewingRole->description }}</flux:text>
            @endif

            <div class="max-h-[55vh] overflow-y-auto pr-1">
                @if ($viewingMatrix['modules'] !== [])
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>{{ __('Module') }}</flux:table.column>
                            @foreach ($viewingMatrix['actions'] as $action)
                                <flux:table.column align="center">{{ ucfirst($action) }}</flux:table.column>
                            @endforeach
                        </flux:table.columns>

                        <flux:table.rows>
                            @foreach ($viewingMatrix['modules'] as $moduleName => $grantedActions)
                                <flux:table.row wire:key="role-view-{{ $moduleName }}">
                                    <flux:table.cell class="font-medium">
                                        {{ ucfirst(str_replace('-', ' ', $moduleName)) }}
                                    </flux:table.cell>
                                    @foreach ($viewingMatrix['actions'] as $action)
                                        <flux:table.cell align="center">
                                            @if (in_array($action, $grantedActions, true))
                                                <flux:icon.check variant="micro" class="mx-auto text-emerald-500" />
                                            @else
                                                <span class="text-zinc-300 dark:text-zinc-600">&mdash;</span>
                                            @endif
                                        </flux:table.cell>
                                    @endforeach
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                @else
                    <flux:text class="text-zinc-400">{{ __('No permissions') }}</flux:text>
                @endif
            </div>
        @endif

        <div class="flex">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost" size="sm">{{ __('Close') }}</flux:button>
            </flux:modal.close>
        </div>
    </div>
</flux:modal>
