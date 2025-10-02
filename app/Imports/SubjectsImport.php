<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Subject;
use Illuminate\Support\Facades\Log;

class SubjectsImport implements ToModel, WithHeadingRow
{
    protected $yearLevel;
    protected $schoolYearId;

    /**
     * @param int|null $schoolYearId The ID of the school year to associate subjects with.
     * @param int|null $yearLevel The year level to associate with the imported subjects.
     */
    public function __construct($schoolYearId, $yearLevel = null)
    {
        $this->schoolYearId = $schoolYearId;
        // This is the key change: we check for an empty string and convert it to null.
        // We also cast the value to an integer to ensure the correct data type is stored.
        $this->yearLevel = is_numeric($yearLevel) ? (int)$yearLevel : null;
    }

    public function model(array $row)
    {
        try {
            // Log the start of the row processing
            Log::info('Processing row for subject: ', $row);

            // Check if subject exists by course_no and the specified school_year_id
            $subject = Subject::where('course_no', $row['course_no'])
                ->where('school_year_id', $this->schoolYearId)
                ->first();

            // Prepare subject data
            $subjectData = [
                'course_no' => $row['course_no'],
                'descriptive_title' => $row['descriptive_title'],
                'units' => $row['units'],
                'pre_requisite' => $row['pre_requisite'] ?? null,
                'school_year_id' => $this->schoolYearId, // Use the provided school year ID
                'year_level' => $this->yearLevel, // Use the provided year level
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
        } catch (\Exception | Exception $e) {
            Log::error('Error importing subject row: ', ['error' => $e->getMessage(), 'row' => $row]);
            return null;
        }
    }
}
