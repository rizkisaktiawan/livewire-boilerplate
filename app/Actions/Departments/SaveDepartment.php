<?php

namespace App\Actions\Departments;

use App\Models\Department;
use Illuminate\Support\Facades\DB;

class SaveDepartment
{
    /**
     * Create or update a department. The model trait records the audit entry.
     *
     * @param  array{name: string, description: string, parent_id: string|null}  $data
     */
    public function handle(array $data, ?string $editingId = null): Department
    {
        return DB::transaction(function () use ($data, $editingId): Department {
            if ($editingId !== null) {
                $department = Department::withTrashed()->findOrFail($editingId);
                $department->update($data);
            } else {
                $department = Department::create($data);
            }

            return $department;
        });
    }
}
