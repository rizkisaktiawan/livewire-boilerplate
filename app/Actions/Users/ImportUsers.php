<?php

namespace App\Actions\Users;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class ImportUsers
{
    /**
     * Import users from a CSV file, skipping rows the caller may not create.
     *
     * @return array{imported: int, errors: array<int, string>}
     */
    public function handle(string $path): array
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('Unable to open the uploaded CSV file.');
        }

        // Skip header
        fgetcsv($handle);

        $importedCount = 0;
        $errors = [];
        $lineNumber = 1;

        DB::transaction(function () use ($handle, &$importedCount, &$errors, &$lineNumber): void {
            while (($row = fgetcsv($handle)) !== false) {
                $lineNumber++;

                if (count($row) < 2) {
                    $errors[] = __('Row :row: expected at least name and email.', ['row' => $lineNumber]);

                    continue;
                }

                $name = trim((string) $row[0]);
                $email = trim((string) $row[1]);
                $deptName = isset($row[2]) ? trim((string) $row[2]) : '';
                $password = isset($row[3]) && trim((string) $row[3]) !== '' ? trim((string) $row[3]) : Str::password(16);

                if ($name === '') {
                    $errors[] = __('Row :row: name is required.', ['row' => $lineNumber]);

                    continue;
                }

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    $errors[] = __('Row :row: ":email" is not a valid email address.', ['row' => $lineNumber, 'email' => $email]);

                    continue;
                }

                // Updating an existing account is an edit, not a create.
                $exists = User::withTrashed()->where('email', $email)->exists();

                if ($exists && ! Gate::allows('edit-users')) {
                    $errors[] = __('Row :row: :email already exists and you cannot edit users.', ['row' => $lineNumber, 'email' => $email]);

                    continue;
                }

                $departmentId = null;

                if ($deptName !== '') {
                    $department = Department::where('name', $deptName)->first();

                    if (! $department) {
                        if (! Gate::allows('create-departments')) {
                            $errors[] = __('Row :row: department ":department" does not exist and you cannot create it.', ['row' => $lineNumber, 'department' => $deptName]);

                            continue;
                        }

                        $department = Department::create(['name' => $deptName]);
                    }

                    $departmentId = $department->id;
                }

                User::withTrashed()->updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => Hash::make($password),
                        'department_id' => $departmentId,
                        'email_verified_at' => now(),
                    ]
                );
                $importedCount++;
            }
        });

        fclose($handle);

        ActivityLog::create([
            'causer_type' => User::class,
            'causer_id' => auth()->id(),
            'action' => 'IMPORT_USERS',
            'description' => 'Imported '.$importedCount.' users from CSV',
            'ip_address' => request()->ip(),
        ]);

        return ['imported' => $importedCount, 'errors' => $errors];
    }
}
