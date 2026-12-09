<?php

namespace App\Actions\Users;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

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

        $rows = [];
        $lineNumber = 1;
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $lineNumber++;
            $rows[] = ['line' => $lineNumber, 'data' => $row];
        }
        fclose($handle);

        if (empty($rows)) {
            return ['imported' => 0, 'errors' => [__('The uploaded CSV file is empty.')]];
        }

        $importedCount = 0;
        $errors = [];
        $emailsToCheck = [];
        $deptNamesToCheck = [];

        foreach ($rows as $item) {
            $row = $item['data'];
            if (count($row) >= 2) {
                $emailsToCheck[] = strtolower(trim((string) $row[1]));
                if (isset($row[2]) && trim((string) $row[2]) !== '') {
                    $deptNamesToCheck[] = trim((string) $row[2]);
                }
            }
        }

        $existingEmails = [];
        if (! empty($emailsToCheck)) {
            $existingEmails = User::withTrashed()
                ->whereIn(DB::raw('LOWER(email)'), array_unique($emailsToCheck))
                ->get(['name', 'email'])
                ->mapWithKeys(fn (User $user) => [strtolower($user->email) => $user->name])
                ->all();
        }

        $existingDepts = [];
        if (! empty($deptNamesToCheck)) {
            $existingDepts = Department::whereIn('name', array_unique($deptNamesToCheck))
                ->pluck('id', 'name')
                ->all();
        }

        $batchUsers = [];
        $importedEmails = [];

        DB::transaction(function () use ($rows, &$importedCount, &$errors, &$existingEmails, &$existingDepts, &$batchUsers, &$importedEmails): void {
            $now = now();
            foreach ($rows as $item) {
                $lineNumber = $item['line'];
                $row = $item['data'];

                if (count($row) < 2) {
                    $errors[] = __('Row :row: expected at least name and email.', ['row' => $lineNumber]);

                    continue;
                }

                $name = trim((string) $row[0]);
                $email = trim((string) $row[1]);
                $deptName = isset($row[2]) ? trim((string) $row[2]) : '';

                if ($name === '') {
                    $errors[] = __('Row :row: name is required.', ['row' => $lineNumber]);

                    continue;
                }

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    $errors[] = __('Row :row: ":email" is not a valid email address.', ['row' => $lineNumber, 'email' => $email]);

                    continue;
                }

                $lowerEmail = strtolower($email);
                if (isset($existingEmails[$lowerEmail])) {
                    $errors[] = __('Row :row: Email ":email" is already registered (under the name: ":existingName"). Skipped.', [
                        'row' => $lineNumber,
                        'email' => $email,
                        'existingName' => $existingEmails[$lowerEmail],
                    ]);

                    continue;
                }

                $departmentId = null;
                if ($deptName !== '') {
                    if (isset($existingDepts[$deptName])) {
                        $departmentId = $existingDepts[$deptName];
                    } else {
                        if (! Gate::allows('create-departments')) {
                            $errors[] = __('Row :row: department ":department" does not exist and you cannot create it.', ['row' => $lineNumber, 'department' => $deptName]);

                            continue;
                        }
                        $department = Department::create(['name' => $deptName]);
                        $existingDepts[$deptName] = $department->id;
                        $departmentId = $department->id;
                    }
                }

                $batchUsers[] = [
                    'id' => (string) Str::ulid(),
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make(Str::random(16)),
                    'department_id' => $departmentId,
                    'is_active' => true,
                    'email_verified_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $existingEmails[$lowerEmail] = $name;
                $importedEmails[] = $email;
                $importedCount++;
            }

            if (! empty($batchUsers)) {
                User::insert($batchUsers);
            }
        });

        // Fetch newly created users in background response for notification
        if (! empty($importedEmails)) {
            dispatch(function () use ($importedEmails) {
                $users = User::whereIn('email', $importedEmails)->get();
                foreach ($users as $user) {
                    try {
                        $token = Password::createToken($user);
                        $user->sendPasswordResetNotification($token);
                    } catch (Throwable) {
                        // Ignore
                    }
                }
            })->afterResponse();
        }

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
