<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <flux:heading level="1" size="xl">{{ __('Analytics & Dashboard Overview') }}</flux:heading>
        <flux:subheading>
            {{ __('Welcome back, :name. Here is your advanced reporting and system metrics.', ['name' => auth()->user()->name]) }}
        </flux:subheading>
    </div>

    <div class="flex items-center gap-3">
        <div class="w-40">
            <flux:select wire:model.live="dateRange" size="sm">
                <option value="7">{{ __('Last 7 Days') }}</option>
                <option value="30">{{ __('Last 30 Days') }}</option>
                <option value="90">{{ __('Last 90 Days') }}</option>
                <option value="all">{{ __('All Time') }}</option>
            </flux:select>
        </div>

        @if (app()->getLocale() === 'id')
            <flux:button href="{{ route('locale.switch', 'en') }}" variant="outline" size="sm" title="Switch to English">
                🇬🇧 EN
            </flux:button>
        @else
            <flux:button href="{{ route('locale.switch', 'id') }}" variant="outline" size="sm" title="Switch to Indonesian">
                🇮🇩 ID
            </flux:button>
        @endif

        <flux:dropdown>
            <flux:button variant="outline" icon="arrow-down-tray" size="sm">
                {{ __('Export Report') }}
            </flux:button>
            <flux:menu>
                <flux:menu.item wire:click="exportReport('csv')">{{ __('CSV') }}</flux:menu.item>
                <flux:menu.item wire:click="exportReport('xlsx')">{{ __('Excel') }}</flux:menu.item>
                <flux:menu.item wire:click="exportReport('pdf')">{{ __('PDF') }}</flux:menu.item>
            </flux:menu>
        </flux:dropdown>

        <flux:button href="{{ route('users.index') }}" variant="primary" icon="users" size="sm">
            {{ __('Manage Users') }}
        </flux:button>
    </div>
</div>
