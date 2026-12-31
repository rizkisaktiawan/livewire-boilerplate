@props([
    'chartData',
    'activityChart',
    'monthly' => false,
])

<flux:card x-data="{ chartTab: 'users' }" class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="space-y-1">
            <flux:heading size="lg">{{ __('Activity Overview') }}</flux:heading>
            <flux:text size="sm">{{ __('Daily registrations and audited actions for the selected period.') }}</flux:text>
        </div>

        <div class="flex items-center gap-1 rounded-lg bg-zinc-100 p-1 text-sm font-medium dark:bg-zinc-800">
            <button type="button" @click="chartTab = 'users'"
                :class="chartTab === 'users' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' :
                    'text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-200'"
                class="rounded-md px-3 py-1.5 transition-colors">
                {{ __('User Registrations') }}
            </button>
            <button type="button" @click="chartTab = 'activity'"
                :class="chartTab === 'activity' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' :
                    'text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-200'"
                class="rounded-md px-3 py-1.5 transition-colors">
                {{ __('Activity Log') }}
            </button>
        </div>
    </div>

    <div x-show="chartTab === 'users'" class="space-y-4">
        @if ($chartData->isEmpty())
            <div class="flex h-64 flex-col items-center justify-center gap-2 text-zinc-400">
                <flux:icon name="chart-bar" variant="outline" class="size-6" />
                <flux:text size="sm">{{ __('No registration data available for this period.') }}</flux:text>
            </div>
        @else
            <x-dashboard.area-chart :series="$chartData->all()" :monthly="$monthly" color="indigo"
                :tooltip="__(':date: :count users')" />

            <div class="flex items-center justify-between">
                <flux:text size="sm">{{ __('Total data points: :count', ['count' => $chartData->count()]) }}</flux:text>
                <flux:text size="sm" class="font-medium text-indigo-600 dark:text-indigo-400">
                    {{ __('Peak: :max registrations', ['max' => $chartData->max('count')]) }}
                </flux:text>
            </div>
        @endif
    </div>

    <div x-show="chartTab === 'activity'" class="space-y-4" style="display: none;">
        @if ($activityChart->isEmpty())
            <div class="flex h-64 flex-col items-center justify-center gap-2 text-zinc-400">
                <flux:icon name="chart-bar" variant="outline" class="size-6" />
                <flux:text size="sm">{{ __('No activity data available for this period.') }}</flux:text>
            </div>
        @else
            <x-dashboard.area-chart :series="$activityChart->all()" :monthly="$monthly" color="sky"
                :tooltip="__(':date: :count actions')" />

            <div class="flex items-center justify-between">
                <flux:text size="sm">{{ __('Total data points: :count', ['count' => $activityChart->count()]) }}</flux:text>
                <flux:text size="sm" class="font-medium text-sky-600 dark:text-sky-400">
                    {{ __('Peak: :max actions', ['max' => $activityChart->max('count')]) }}
                </flux:text>
            </div>
        @endif
    </div>
</flux:card>
