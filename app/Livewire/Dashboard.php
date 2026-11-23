<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalRoles' => Role::count(),
            'totalDepartments' => Department::count(),
            'totalActivityLogs' => ActivityLog::count(),
            'recentLogs' => ActivityLog::with('user')->latest()->take(5)->get(),
            'departments' => Department::withCount('users')->get(),
        ]);
    }
}
