<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SubjectsImport;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\StudentSubjectLoad;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class SubjectController extends Controller
{
public function index(Request $request)
{
    $query = Subject::query();

    // 1. Get all available school years for the filter options
    // Order by school_year and semester for a logical display
    $schoolYears = SchoolYear::orderBy('school_year', 'desc')
                             ->orderBy('semester', 'desc')
                             ->get();

    // 2. Determine the currently active school year from the database
    // This variable will be passed to the view for prominent display and badge logic.
    $currentSchoolYear = $schoolYears->where('is_current', true)->first(); // This is the key!

    // 3. Determine the school_year_id to filter by
    $selectedSchoolYearId = $request->input('school_year_id');

    // If no school_year_id is explicitly requested, default to the 'is_current' one.
    // If no 'is_current' exists, default to the latest available school year.
    // If an 'All School Years' option is clicked, $selectedSchoolYearId would be null.
    if (empty($selectedSchoolYearId) && $selectedSchoolYearId !== null) { // Added explicit check for null to allow "All" button
        if ($currentSchoolYear) {
            $selectedSchoolYearId = $currentSchoolYear->id;
        } elseif ($schoolYears->isNotEmpty()) {
            // Fallback to the latest school year if no 'current' is set
            $selectedSchoolYearId = $schoolYears->first()->id;
        }
    }

    // 4. Apply the school_year_id filter
    // Only filter if a specific school_year_id is selected (not null, which implies 'All School Years')
    if ($selectedSchoolYearId !== null) {
        $query->where('school_year_id', $selectedSchoolYearId);
    }

    // 5. Get distinct year levels relevant to the selected school year (after school_year filter)
    // IMPORTANT: Re-run query for year levels based on the *current* query state
    // so it only shows year levels available in the filtered school year.
    // If no school year is selected, this will get year levels from all subjects.
    $yearLevels = $query->distinct()->pluck('year_level')->sort()->filter()->values();

    // 6. Apply search filter if present
    if ($request->filled('search')) {
        $search = $request->get('search');
        $query->where(function($q) use ($search) {
            $q->where('course_no', 'LIKE', "%$search%")
              ->orWhere('descriptive_title', 'LIKE', "%$search%");
        });
    }

    // 7. Apply year_level filter if present
    if ($request->filled('year_level')) {
        $query->where('year_level', $request->get('year_level'));
    }

    // 8. Paginate the results
    $subjects = $query->orderBy('descriptive_title')->paginate(10);

    // 9. Pass all necessary variables to the view, including $currentSchoolYear
    return view('admin.subject.index', compact('subjects', 'yearLevels', 'schoolYears', 'selectedSchoolYearId', 'currentSchoolYear'));
}

   public function create()
{
    $schoolYears = SchoolYear::all();
    return view('admin.subject.create', compact('schoolYears'));
}

public function store(Request $request)
{
    $request->validate([
        'course_no' => 'required|string|max:255',
        'descriptive_title' => 'required|string|max:255',
        'units' => 'required|integer',
        'year_level' => 'required|integer',
        'pre_requisite' => 'nullable|string|max:255',
        'school_year_id' => 'required|exists:school_years,id', // ✅ validate
    ]);

    try {
        Subject::create([
            'course_no'         => $request->course_no,
            'descriptive_title' => $request->descriptive_title,
            'units'             => $request->units,
            'year_level'        => $request->year_level,
            'pre_requisite'     => $request->pre_requisite,
            'school_year_id'    => $request->school_year_id, // ✅ store relation
        ]);

        return redirect()->route('subject.index')->with('success', 'Subject created successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => 'Failed to create subject: ' . $e->getMessage()]);
    }
}

    

       public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
            'school_year_id' => 'required|integer',
            'year_level' => 'nullable|integer|min:1|max:4' 
        ]);
    
        $schoolYearId = $request->school_year_id;
        $yearLevel = $request->year_level ?? null;
    
        Excel::import(new SubjectsImport($schoolYearId, $yearLevel), $request->file('file'));
    
        return redirect()->back()->with('success', 'Subjects imported successfully!');
    }

    
public function destroy($id)
{
    try {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->back()->with('success', 'Subject deleted successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => 'Failed to delete subject: ' . $e->getMessage()]);
    }
}
public function edit($id)
{
    try {
        $subject = Subject::findOrFail($id);
        $schoolYears = SchoolYear::all(); // ✅ fetch school years
        return view('admin.subject.edit', compact('subject', 'schoolYears'));
    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => 'Subject not found: ' . $e->getMessage()]);
    }
}

public function update(Request $request, $id)
{
    $request->validate([
        'course_no' => 'required|string|max:255',
        'descriptive_title' => 'required|string|max:255',
        'units' => 'required|integer',
        'year_level' => 'required|integer',
        'pre_requisite' => 'nullable|string|max:255',
        'school_year_id' => 'required|exists:school_years,id', // ✅ validate school year
    ]);

    try {
        $subject = Subject::findOrFail($id);

        $subject->update([
            'course_no'         => $request->course_no,
            'descriptive_title' => $request->descriptive_title,
            'units'             => $request->units,
            'year_level'        => $request->year_level,
            'pre_requisite'     => $request->pre_requisite,
            'school_year_id'    => $request->school_year_id, // ✅ update school year
        ]);

        return redirect()->route('subject.index')->with('success', 'Subject updated successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => 'Failed to update subject: ' . $e->getMessage()]);
    }
}

public function show($id)
{
    $subject = Subject::with('schoolYear')->findOrFail($id);
    return view('admin.subject.show', compact('subject'));
}
public function sysetting()

{
    $schoolYears = SchoolYear::orderBy('school_year', 'desc')->get();

    return view('admin.subject.sysetting' , compact('schoolYears'));
    }


    public function storeSySettings(Request $request)
    {
        $request->validate([
            'school_year' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
        ]);
    
        SchoolYear::create([
            'school_year' => $request->school_year,
            'semester' => $request->semester,
        ]);
    
        return back();
    }
    public function setCurrent($id)
{
    SchoolYear::where('is_current', 'yes')->update(['is_current' => 'no']);

    SchoolYear::where('id', $id)->update(['is_current' => 'yes']);

    return back();
}

public function assignSubjectLoads()
    {
        try {
            // Start a database transaction to ensure atomicity
            DB::beginTransaction();

            // Retrieve the ID of the current school year
            $currentSchoolYear = DB::table('school_years')
                ->where('is_current', 'yes')
                ->value('id');

            // If no current school year is found, return with an error
            if (!$currentSchoolYear) {
                DB::rollBack(); // Rollback the transaction as no school year was found
                return back()->withErrors(['error' => 'No current school year found. Please set one.']);
            }

            // Get all students from the database
            $students = Student::all();

            // Iterate through each student
            foreach ($students as $student) {
                // Get subjects relevant to the student's year level
                $subjects = Subject::where('year_level', $student->year_level)->get();

                // Iterate through each subject for the current student
                foreach ($subjects as $subject) {
                    // Check if a StudentSubjectLoad entry already exists for this student,
                    // subject, and current school year.
                    $exists = StudentSubjectLoad::where('student_id', $student->id)
                        ->where('subject_id', $subject->id)
                        ->where('school_year_id', $currentSchoolYear)
                        ->exists();

                    // If the entry does not exist, create a new one
                    if (!$exists) {
                        StudentSubjectLoad::create([
                            'student_id'     => $student->id,
                            'subject_id'     => $subject->id,
                            'school_year_id' => $currentSchoolYear,
                            'user_id'        => $student->user_id, // Added user_id from the student
                            // 'prelim_grade' and other grade fields are nullable by default,
                            // so they don't need to be explicitly set here unless you want
                            // a default value other than NULL.
                        ]);
                    }
                }
            }

            // Commit the transaction if all operations were successful
            DB::commit();

            // Redirect back with a success message
            return back()->with('success', 'Subjects assigned successfully!');
        } catch (\Throwable $e) {
            // Rollback the transaction in case of any error
            DB::rollBack();

            // Log the detailed error message and stack trace
            Log::error('Error assigning subjects: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            // Redirect back with a generic error message for the user
            return back()->withErrors(['error' => 'An error occurred while assigning subjects. Please check the logs for more details.']);
        }
    }
}