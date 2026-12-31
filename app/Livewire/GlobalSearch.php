<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class GlobalSearch extends Component
{
    public bool $open = false;

    public string $query = '';

    public function updatedOpen(bool $value): void
    {
        if (! $value) {
            $this->query = '';
        }
    }

    #[On('open-global-search')]
    public function openModal(): void
    {
        $this->open = true;
    }

    public function toggle(): void
    {
        $this->open = ! $this->open;
        if (! $this->open) {
            $this->query = '';
        }
    }

    public function close(): void
    {
        $this->open = false;
        $this->query = '';
    }

    /**
     * @return array<int, array{label: string, icon: string, route?: string, items: array<int, array{title: string, subtitle: string, url: string}>}>
     */
    #[Computed]
    public function results(): array
    {
        $term = trim($this->query);

        if (strlen($term) < 2) {
            return [];
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        $results = [];

        // Modules & Pages search
        $modules = [
            [
                'title' => __('Dashboard'),
                'subtitle' => __('Main dashboard overview'),
                'url' => route('dashboard'),
                'icon' => 'home',
                'can' => true,
            ],
            [
                'title' => __('Landing Page'),
                'subtitle' => __('Public landing page'),
                'url' => route('home'),
                'icon' => 'globe-alt',
                'can' => true,
            ],
            [
                'title' => __('Users Management'),
                'subtitle' => __('Manage system users and access'),
                'url' => route('users.index'),
                'icon' => 'users',
                'can' => Gate::allows('view-users'),
            ],
            [
                'title' => __('Roles & Permissions'),
                'subtitle' => __('Manage roles and permissions'),
                'url' => route('roles.index'),
                'icon' => 'shield-check',
                'can' => Gate::allows('view-roles'),
            ],
            [
                'title' => __('Departments'),
                'subtitle' => __('Manage organizational departments'),
                'url' => route('departments.index'),
                'icon' => 'building-office',
                'can' => Gate::allows('view-departments'),
            ],
            [
                'title' => __('Activity Logs'),
                'subtitle' => __('View system activity audit logs'),
                'url' => route('activity-logs'),
                'icon' => 'clipboard-document-list',
                'can' => Gate::allows('view-activity-logs'),
            ],
            [
                'title' => __('Profile Settings'),
                'subtitle' => __('Update profile information'),
                'url' => route('profile.edit'),
                'icon' => 'user-circle',
                'can' => true,
            ],
            [
                'title' => __('Appearance Settings'),
                'subtitle' => __('Customize app theme and appearance'),
                'url' => route('appearance.edit'),
                'icon' => 'paint-brush',
                'can' => true,
            ],
            [
                'title' => __('Security Settings'),
                'subtitle' => __('Manage password and security'),
                'url' => route('security.edit'),
                'icon' => 'lock-closed',
                'can' => true,
            ],
        ];

        $filteredModules = collect($modules)
            ->filter(fn ($m) => $m['can'] && (
                $term === '*' ||
                str_contains(strtolower($m['title']), strtolower($term)) ||
                str_contains(strtolower($m['subtitle']), strtolower($term))
            ))
            ->take(5)
            ->map(fn ($m) => [
                'title' => $m['title'],
                'subtitle' => $m['subtitle'],
                'url' => $m['url'],
            ])
            ->toArray();

        if (count($filteredModules) > 0) {
            $results[] = [
                'label' => __('Modules & Pages'),
                'icon' => 'squares-2x2',
                'items' => $filteredModules,
            ];
        }

        if (Gate::allows('view-users')) {
            $results[] = [
                'label' => __('Users'),
                'icon' => 'users',
                'route' => 'users.index',
                'items' => User::query()
                    ->when($term !== '*', fn ($q) => $q->where(function ($q) use ($like): void {
                        $q->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    }))
                    ->limit(5)
                    ->get()
                    ->map(fn (User $user) => [
                        'title' => $user->name,
                        'subtitle' => $user->email,
                        'url' => route('users.index'),
                    ])
                    ->toArray(),
            ];
        }

        if (Gate::allows('view-roles')) {
            $results[] = [
                'label' => __('Roles'),
                'icon' => 'shield-check',
                'route' => 'roles.index',
                'items' => Role::query()
                    ->when($term !== '*', fn ($q) => $q->where('name', 'like', $like))
                    ->limit(5)
                    ->get()
                    ->map(fn (Role $role) => [
                        'title' => $role->name,
                        'subtitle' => $role->description ?? __('No description'),
                        'url' => route('roles.index'),
                    ])
                    ->toArray(),
            ];
        }

        if (Gate::allows('view-departments')) {
            $results[] = [
                'label' => __('Departments'),
                'icon' => 'building-office',
                'route' => 'departments.index',
                'items' => Department::query()
                    ->when($term !== '*', fn ($q) => $q->where('name', 'like', $like))
                    ->limit(5)
                    ->get()
                    ->map(fn (Department $department) => [
                        'title' => $department->name,
                        'subtitle' => $department->parent->name ?? __('Top level'),
                        'url' => route('departments.index'),
                    ])
                    ->toArray(),
            ];
        }

        if (Gate::allows('view-activity-logs')) {
            $results[] = [
                'label' => __('Activity Logs'),
                'icon' => 'clipboard-document-list',
                'route' => 'activity-logs',
                'items' => ActivityLog::query()
                    ->when($term !== '*', fn ($q) => $q->where(function ($q) use ($like): void {
                        $q->where('description', 'like', $like)
                            ->orWhere('action', 'like', $like)
                            ->orWhere('event', 'like', $like)
                            ->orWhere('log_name', 'like', $like);
                    }))
                    ->latest()
                    ->limit(5)
                    ->get()
                    ->map(fn (ActivityLog $log) => [
                        'title' => $log->description ?? $log->action ?? __('Activity Log'),
                        'subtitle' => $log->created_at?->diffForHumans() ?? '',
                        'url' => route('activity-logs'),
                    ])
                    ->toArray(),
            ];
        }

        return $results;
    }

    public function render(): View
    {
        return view('livewire.global-search');
    }
}
