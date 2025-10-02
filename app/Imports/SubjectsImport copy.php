<?php

namespace App\Imports;

use App\Models\Subject;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SubjectsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        try {
            // Log the start of the row processing
            Log::info('Processing row for subject: ', $row);

            // Check if subject exists by course_no
            $subject = Subject::where('course_no', $row['course_no'])->first();

            // Prepare subject data
            $subjectData = [
                'course_no' => $row['course_no'],
                'descriptive_title' => $row['descriptive_title'],
                'units' => $row['units'],
                'pre_requisite' => $row['pre_requisite'] ?? null,
            ];

            if (!$subject) {
                // Create new subject
                $subject = Subject::create($subjectData);
                Log::info('Subject created: ', ['subject_id' => $subject->id, 'course_no' => $subject->course_no]);
            } else {
                // Check if subject data has changed
                if (array_diff_assoc($subjectData, $subject->only(array_keys($subjectData)))) {
                    $subject->update($subjectData);
                    Log::info('Subject updated: ', ['subject_id' => $subject->id, 'course_no' => $subject->course_no]);
                } else {
                    Log::info('No changes in subject data, skipping update.', ['course_no' => $row['course_no']]);
                }
            }

            return $subject;
        } catch (\Exception $e) {
            // Log any errors during the import
            Log::error('Error importing subject row: ', ['error' => $e->getMessage(), 'row' => $row]);
            return null;
        }
    }
}
