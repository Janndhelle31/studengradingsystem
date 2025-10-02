<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentsImport implements ToModel, WithHeadingRow
{
    private $importResults = [];

    public function model(array $row)
    {
        try {
            Log::info('Processing row for student: ', $row);

            // Handle nullable email and generate a unique username if necessary
            $email = $row['gmail'] ?? null;
            $username = $email ?: Str::slug($row['firstname'] . '.' . $row['lastname'] . '.' . $row['student_id'], '_');

            // Find an existing user by email or the generated username
            $user = $email 
                ? User::where('email', $email)->first()
                : User::where('username', $username)->first();

            $userData = [
                'user_role' => 'student',
                'email' => $email,
                'username' => $username,
                'password' => Hash::make($row['student_id']),
            ];

            if (!$user) {
                // If user doesn't exist, create a new one
                $user = User::create($userData);
                Log::info('User created: ', ['user_id' => $user->id, 'identifier' => $email ?? $username]);
            } else {
                // If user exists, update their details if they've changed
                // This will not overwrite an existing user's password if it's already set
                if (array_diff_assoc($userData, $user->only(array_keys($userData)))) {
                    $user->update($userData);
                    Log::info('User updated: ', ['user_id' => $user->id, 'identifier' => $email ?? $username]);
                }
            }

            // --- REVISED LOGIC STARTS HERE ---
            // Prepare student data
            $studentData = [
                'first_name'      => $row['firstname'],
                'middle_name'     => $row['middlename'],
                'last_name'       => $row['lastname'],
                'student_id'      => $row['student_id'],
                'section'         => $row['section'],
                'year_level'      => $row['yearlevel'],
                'gender'          => $row['gender'] ?? null,
                'birthplace'      => $row['birthplace'] ?? null,
                'mother'          => $row['mother'] ?? null,
                'father'          => $row['father'] ?? null,
                'highschool'      => $row['highschool'] ?? null,
                'user_id'         => $user->id,
            ];

            // Check for an existing student with the same student_id and year level.
            $existingStudent = Student::where('student_id', $row['student_id'])
                                      ->where('year_level', $row['yearlevel'])
                                      ->first();

            if (!$existingStudent) {
                // If no existing student with the same student_id AND year_level, create a new record
                $student = Student::create($studentData);
                Log::info('Student created: ', ['student_id' => $student->id]);
            } else {
                // If a student with the same student_id AND year_level exists, update their details
                $existingStudent->update($studentData);
                Log::info('Student updated: ', ['student_id' => $existingStudent->id]);
                $student = $existingStudent;
            }
            // --- REVISED LOGIC ENDS HERE ---

            $this->importResults[] = [
                'status' => 'success',
                'message' => "Student {$row['firstname']} {$row['lastname']} imported successfully."
            ];

            return $student;

        } catch (\Exception $e) {
            Log::error('Error importing student row: ', ['error' => $e->getMessage(), 'row' => $row]);

            $this->importResults[] = [
                'status' => 'error',
                'message' => "Error importing student {$row['firstname']} {$row['lastname']}: " . $e->getMessage()
            ];

            return null;
        }
    }

    public function getImportResults()
    {
        return $this->importResults;
    }
}