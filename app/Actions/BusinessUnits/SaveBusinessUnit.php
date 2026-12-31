<?php

namespace App\Actions\BusinessUnits;

use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;

class SaveBusinessUnit
{
    /**
     * Create or update a business unit. The model trait records the audit entry.
     *
     * @param  array{name: string, code: string|null, description: string|null, parent_id: string|null}  $data
     */
    public function handle(array $data, ?string $editingId = null): BusinessUnit
    {
        return DB::transaction(function () use ($data, $editingId): BusinessUnit {
            if ($editingId !== null) {
                $businessUnit = BusinessUnit::withTrashed()->findOrFail($editingId);
                $businessUnit->update($data);
            } else {
                $businessUnit = BusinessUnit::create($data);
            }

            return $businessUnit;
        });
    }
}
