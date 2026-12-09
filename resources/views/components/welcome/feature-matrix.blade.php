@php
    $matrix = [
        [
            'icon' => 'users',
            'title' => __('RBAC & Users'),
            'description' => __(
                'Granular access control via Spatie Permission, bulk actions, soft deletes, and CSV import/export.',
            ),
        ],
        [
            'icon' => 'clipboard-document-list',
            'title' => __('Audit Trails'),
            'description' => __(
                'Track every user action, IP address, and system event with searchable logs and exportable reports.',
            ),
        ],
        [
            'icon' => 'building-office-2',
            'title' => __('Departments'),
            'description' => __('Organize users into departments and hierarchies with clean management interfaces.'),
        ],
        [
            'icon' => 'shield-check',
            'title' => __('Zero Trust Security'),
            'description' => __(
                'Fortify-powered auth with TOTP 2FA, password confirmation, and WebAuthn biometric passkeys.',
            ),
        ],
    ];
@endphp

<div
    class="rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xl shadow-zinc-950/5 overflow-hidden">
    <div
        class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between bg-zinc-50/70 dark:bg-zinc-900/80">
        <div class="flex items-center gap-2">
            <span class="size-2 rounded-full bg-emerald-500"></span>
            <span
                class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wider">{{ __('Enterprise Feature Matrix') }}</span>
        </div>
        <span
            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-zinc-200/60 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
            Laravel {{ Illuminate\Foundation\Application::VERSION }}
        </span>
    </div>

    <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-zinc-200 dark:divide-zinc-800 text-xs">
        @foreach ($matrix as $item)
            <div class="p-6 space-y-3">
                <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-sm">
                    <flux:icon :name="$item['icon']" class="size-4" />
                    <span>{{ $item['title'] }}</span>
                </div>
                <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">{{ $item['description'] }}</p>
            </div>
        @endforeach
    </div>
</div>
