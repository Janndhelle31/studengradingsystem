<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Feedback;
use App\Models\SchoolYear;
use App\Models\FeedbackReply;
use App\Models\StudentSubjectLoad;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class StudentPanelController extends Controller
{
      public function dashboard(Request $request) // Inject Request to get query parameters
    {
        $student = auth()->user()->student;

        if (!$student) {
            return redirect()->back()->with('error', 'Student profile not found.');
        }

        // Get all available school years for the dropdown filter
        $schoolYears = SchoolYear::orderBy('school_year', 'desc')->get();

        // Determine the selected school year
        $selectedSchoolYearId = $request->input('school_year_id');

        // If no school_year_id is provided, default to the current active school year
        if (empty($selectedSchoolYearId)) {
            $currentSchoolYear = SchoolYear::where('is_current', 'yes')->first(); // Using 'yes' as per your recent correction
            $selectedSchoolYearId = $currentSchoolYear ? $currentSchoolYear->id : null;
        }

        $gradesQuery = StudentSubjectLoad::where('student_id', $student->id)
            ->with(['subject', 'schoolYear'])
            ->join('school_years', 'student_subject_loads.school_year_id', '=', 'school_years.id');

        // Apply the school year filter if a valid one is selected
        if ($selectedSchoolYearId) {
            $gradesQuery->where('student_subject_loads.school_year_id', $selectedSchoolYearId);
        }

        $gradesBySemester = $gradesQuery
            ->orderBy('school_years.school_year', 'asc')
            ->orderByRaw("FIELD(school_years.semester, '1st Semester', '2nd Semester', 'Summer')")
            ->select('student_subject_loads.*')
            ->get();

        // Debugging step: Inspect the raw data BEFORE mapping (keep this for development)
        // dd($gradesBySemester->toArray());

        $gradesBySemester = $gradesBySemester->map(function ($grade) {
            // Ensure grades are treated as numbers. If DB stores NULL or empty string, ?? 0 handles it.
            $prelim = (float)($grade->prelim_grade ?? 0);
            $midterm = (float)($grade->midterm_grade ?? 0);
            $prefinal = (float)($grade->prefinal_grade ?? 0);
            $final = (float)($grade->final_grade ?? 0);

            $gradesArray = [$prelim, $midterm, $prefinal, $final];
            $sumOfGrades = array_sum($gradesArray);
            $countOfGrades = 0;
            foreach ($gradesArray as $g) {
                if ($g > 0) { // Only count grades that have a value greater than 0
                    $countOfGrades++;
                }
            }

            $grade->final_average = ($countOfGrades > 0) ? round($sumOfGrades / $countOfGrades, 2) : 0;

            // Status determination logic
            if (empty($grade->status) || $grade->status === 'No Grade Yet') {
                if ($grade->final_average === 0) {
                    $grade->status = 'No Grade Yet';
                } elseif ($grade->final_average >= 75) {
                    $grade->status = 'Passed';
                } else {
                    $grade->status = 'Failed';
                }
            }

            return $grade;
        })
        ->groupBy(function($grade) {
            return $grade->schoolYear->school_year . ' - ' . $grade->schoolYear->semester;
        });

        $feedbacks = Feedback::where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.dashboard', compact('student', 'gradesBySemester', 'feedbacks', 'schoolYears', 'selectedSchoolYearId'));
    }
    public function profile()
{
    $user = auth()->user(); 

    return view('student.profile.profile', compact('user'));
}


    public function view($id)
{
    $studentId = auth()->user()->student->id;

    $subjectLoad = StudentSubjectLoad::with('subject')
                    ->where('student_id', $studentId)
                    ->where('id', $id)
                    ->firstOrFail();

    return view('student.subjectview', compact('subjectLoad'));
}


    public function index()
    {
        $students = Student::all();
        return view('student.studentdashboard', compact('students'));
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students',
            'grade' => 'required|numeric|min:0|max:100',
        ]);

        Student::create($request->all());

        return redirect()->route('student.index')->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('student.show', compact('student'));
    }

    public function editProfile()
    {
        $user = auth()->user(); 
        return view('student.profile.edit', compact('user'));
    }


    public function updateprofile(Request $request)
    {
        $user = auth()->user();
    
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed', 
        ]);
    
        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);
    
    

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
    
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('student.index')->with('success', 'Student deleted successfully.');
    }

    public function subjects()
    {
        $student = auth()->user()->student;
    
        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }
    
        $subjects = StudentSubjectLoad::where('student_id', $student->id)
                    ->with('subject') 
                    ->get();
    
        return view('student.subjects', compact('subjects'));
    }
    public function grades()
{
    $studentId = auth()->user()->student->id;

    $student = auth()->user()->student;

    $feedbacks = Feedback::where('student_id', $student->id)
    ->latest()
    ->get();

    $grades = StudentSubjectLoad::where('student_id', $studentId)
    ->with('subject')
    ->get()
    ->map(function ($grade) {
        $prelim = is_numeric($grade->prelim_grade) ? $grade->prelim_grade : 0;
        $midterm = is_numeric($grade->midterm_grade) ? $grade->midterm_grade : 0;
        $prefinal = is_numeric($grade->prefinal_grade) ? $grade->prefinal_grade : 0;
        $final = is_numeric($grade->final_grade) ? $grade->final_grade : 0;

        $grade->final_average = round(($prelim + $midterm + $prefinal + $final) / 4, 2);
        
        return $grade;

        
    });
    return view('student.grades', compact('grades', 'feedbacks'));
}
public function reply(Request $request, $id)
{
    $request->validate([
        'reply' => 'required|string|max:500',
    ]);

    $feedback = Feedback::findOrFail($id);

    FeedbackReply::create([
        'feedback_id' => $feedback->id,
        'user_id' => $request->user_id,
        'reply' => $request->reply,
    ]);

    return redirect()->back()->with('success', 'Your reply has been sent.');
}


}
