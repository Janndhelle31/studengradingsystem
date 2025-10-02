<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\StudentSubjectLoad;
use App\Models\SchoolYear;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\GradePostedNotification;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterImport;
use Illuminate\Support\Facades\Validator;

class GradesImport implements OnEachRow, WithHeadingRow, WithEvents
{
    private $subjectId;
    private $currentSchoolYearId;
    private $processedStudents = [];

    public function __construct($subjectId)
    {
        $this->subjectId = $subjectId;
$this->currentSchoolYearId = SchoolYear::where('is_current', 'yes')->value('id');    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function(AfterImport $event) {
                $this->sendEmailsToStudents();
            },
        ];
    }

    public function onRow(Row $row)
    {
        $row = $row->toArray();

        $validator = Validator::make($row, [
            'id_no' => 'required|integer',
            'prelim_grade' => 'nullable|numeric|min:0|max:100',
            'midterm_grade' => 'nullable|numeric|min:0|max:100',
            'prefinal_grade' => 'nullable|numeric|min:0|max:100',
            'final_grade' => 'nullable|numeric|min:0|max:100',
            'final_average' => 'nullable|numeric|min:0|max:100',
            'remarks' => 'nullable|string',
            'default' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            Log::warning('Validation failed: ' . json_encode($validator->errors()->all()));
            return;
        }

        $student = Student::with('user')->where('student_id', $row['id_no'])->first();

        if (!$student) {
            Log::warning("Student with ID NO '{$row['id_no']}' not found.");
            return;
        }

        $subjectLoad = StudentSubjectLoad::where('student_id', $student->id)
            ->where('subject_id', $this->subjectId)
            ->first();

        if (!$subjectLoad) {
            Log::warning("Student '{$student->id}' not enrolled in subject '{$this->subjectId}'.");
            return;
        }

        $subjectLoad->update([
            'prelim_grade' => $row['prelim_grade'] ?? null,
            'midterm_grade' => $row['midterm_grade'] ?? null,
            'prefinal_grade' => $row['prefinal_grade'] ?? null,
            'final_grade' => $row['final_grade'] ?? null,
            'final_average' => $row['final_average'] ?? null,
            'remarks' => $row['remarks'] ?? null,
            'default' => $row['default'] ?? null,
            'school_year_id' => $this->currentSchoolYearId,
        ]);

        // Store processed student for email notification
        if ($student->user && $student->user->email) {
            $this->processedStudents[] = [
                'email' => $student->user->email,
                'name' => $student->user->name,
                'student_id' => $student->student_id,
                'subject_id' => $this->subjectId,
                'grades' => [
                    'prelim' => $row['prelim_grade'],
                    'midterm' => $row['midterm_grade'],
                    'prefinal' => $row['prefinal_grade'],
                    'final' => $row['final_grade'],
                    'average' => $row['final_average'],
                    'remarks' => $row['remarks']
                ]
            ];
        }

        Log::info("Grades updated for student ID '{$student->id}'.");
    }

  protected function sendEmailsToStudents()
{
    if (empty($this->processedStudents)) {
        Log::warning('No students with valid email addresses processed');
        return;
    }

    $successCount = 0;
    $failCount = 0;
    $failedEmails = [];

    foreach ($this->processedStudents as $student) {
        try {
            $subjectName = "Subject ID: {$student['subject_id']}";
            $message = [
                'title' => 'Your Grades Have Been Updated',
                'student_name' => $student['name'],
                'student_id' => $student['student_id'],
                'subject' => $subjectName,
                'grades' => $student['grades'],
                'body' => 'Your grades have been updated. Please review them below:'
            ];

            // Add debug log before sending
            Log::debug("Attempting to send email to: {$student['email']}", [
                'student_id' => $student['student_id'],
                'subject_id' => $student['subject_id']
            ]);

            Mail::to($student['email'])
                ->send(new GradePostedNotification($message));
            
            $successCount++;
            Log::info("Grade notification sent to {$student['email']}");
            
            // Add small delay between emails to avoid rate limiting
            usleep(200000); // 0.2 seconds
            
        } catch (\Exception $e) {
            $failCount++;
            $failedEmails[] = $student['email'];
            Log::error("Failed to send email to {$student['email']}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    Log::info("Email sending summary", [
        'success_count' => $successCount,
        'fail_count' => $failCount,
        'failed_emails' => $failedEmails
    ]);
}
}