<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentSubjectLoad;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF; // For generating the prospectus PDF

class ProgramHeadController extends Controller
{
   
    // 📌 Dashboard for the Program Head
  public function index()
    {
        // 1. Get total male and female student counts
        // This assumes 'gender' is a column in your 'students' table (using the Student model)
        $totalMaleStudents = Student::where('gender', 'Male')->count();
        $totalFemaleStudents = Student::where('gender', 'Female')->count();

        // 2. Get gender distribution by year level
        // This query groups by year_level and counts males/females within each group
        $genderCounts = Student::select(
                'year_level',
                DB::raw('COUNT(CASE WHEN gender = "Male" THEN 1 END) as male'),
                DB::raw('COUNT(CASE WHEN gender = "Female" THEN 1 END) as female')
            )
            ->groupBy('year_level')
            ->orderBy('year_level')
            ->get();

        // 3. Get all users who are students or program heads (as per your initial query)
        // This might be used for a general user list, if needed on the dashboard
        $students = User::whereIn('user_role', ['student', 'program_head'])->get();

        // Pass all collected data to the dashboard view
        return view('programhead.dashboard', compact(
            'students',
            'genderCounts',
            'totalMaleStudents',
            'totalFemaleStudents'
        ));
    }
    // 📌 Show grades for a specific student
    public function editGrades($id)
    {
        $student = User::findOrFail($id);
        $grades = StudentSubjectLoad::where('student_id', $id)->get();
        return view('programhead.edit-grades', compact('student', 'grades'));
    }

    // 📌 Update student grades
    public function updateGrades(Request $request, $id)
    {
        $request->validate([
            'grades.*.first_grade' => 'nullable|numeric|min:0|max:100',
            'grades.*.second_grade' => 'nullable|numeric|min:0|max:100',
            'grades.*.third_grade' => 'nullable|numeric|min:0|max:100',
            'grades.*.fourth_grade' => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($request->grades as $subjectLoadId => $gradeData) {
            $subjectLoad = StudentSubjectLoad::find($subjectLoadId);
            if ($subjectLoad) {
                $subjectLoad->update([
                    'first_grade' => $gradeData['first_grade'] ?? null,
                    'second_grade' => $gradeData['second_grade'] ?? null,
                    'third_grade' => $gradeData['third_grade'] ?? null,
                    'fourth_grade' => $gradeData['fourth_grade'] ?? null,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Grades updated successfully.');
    }

    // 📌 Generate and print the student's prospectus
}
