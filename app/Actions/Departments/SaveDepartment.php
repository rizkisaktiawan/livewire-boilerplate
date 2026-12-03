<?php

namespace App\Actions\Departments;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SaveDepartment
{
    /**
     * Create or update a department and write the audit entry.
     *
     * @param  array{name: string, description: string, parent_id: string|null}  $data
     */
    public function handle(array $data, ?string $editingId = null): Department
    {
        return DB::transaction(function () use ($data, $editingId): Department {
            if ($editingId !== null) {
                $department = Department::withTrashed()->findOrFail($editingId);
                $department->update($data);
                $action = 'UPDATE_DEPARTMENT';
                $description = 'Updated department: '.$department->name;
            } else {
                $department = Department::create($data);
                $action = 'CREATE_DEPARTMENT';
                $description = 'Created department: '.$department->name;
            }

            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
            ]);

            return $department;
        });
    }
}
