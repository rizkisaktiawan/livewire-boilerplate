@props([
    'departments',
    'totalDeptUsers',
])

<flux:card class="space-y-4">
    <div class="flex items-center justify-between gap-2">
        <div class="space-y-1">
            <flux:heading size="lg">{{ __('Departments') }}</flux:heading>
            <flux:text size="sm">{{ __('User distribution across units.') }}</flux:text>
        </div>
        <flux:button href="{{ route('departments.index') }}" variant="ghost" size="sm">
            {{ __('Manage') }}
        </flux:button>
    </div>

    <div class="space-y-4">
        @forelse ($departments as $department)
            @php
                $departmentPercentage = round(($department->users_count / $totalDeptUsers) * 100);
            @endphp
            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <flux:text size="sm" variant="strong">{{ $department->name }}</flux:text>
                    <flux:text size="sm">
                        {{ __(':count users', ['count' => $department->users_count]) }} ({{ $departmentPercentage }}%)
                    </flux:text>
                </div>
                <flux:progress value="{{ max($departmentPercentage, 4) }}" color="sky" />
            </div>
        @empty
            <div class="flex flex-col items-center justify-center gap-2 py-6 text-zinc-400">
                <flux:icon name="building-office" variant="outline" class="size-6" />
                <flux:text size="sm">{{ __('No departments available.') }}</flux:text>
            </div>
        @endforelse
    </div>
</flux:card>
