<?php

namespace App\Actions\BusinessUnits;

use App\Models\ActivityLog;
use App\Models\BusinessUnit;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SaveBusinessUnit
{
    /**
     * Create or update a business unit and write the audit entry.
     *
     * @param  array{name: string, code: string|null, description: string|null, parent_id: string|null}  $data
     */
    public function handle(array $data, ?string $editingId = null): BusinessUnit
    {
        return DB::transaction(function () use ($data, $editingId): BusinessUnit {
            if ($editingId !== null) {
                $businessUnit = BusinessUnit::withTrashed()->findOrFail($editingId);
                $businessUnit->update($data);
                $action = 'UPDATE_BUSINESS_UNIT';
                $description = 'Updated business unit: '.$businessUnit->name;
            } else {
                $businessUnit = BusinessUnit::create($data);
                $action = 'CREATE_BUSINESS_UNIT';
                $description = 'Created business unit: '.$businessUnit->name;
            }

            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
            ]);

            return $businessUnit;
        });
    }
}
