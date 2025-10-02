<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Student; 
use App\Models\Subject;
use App\Models\FeedbackReply;
use App\Models\StudentSubjectLoad;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\GradesImport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;



class GradesController extends Controller

{
    public function index(Request $request)
    {
        $yearLevels = Student::distinct()->pluck('year_level')->sort()->filter()->values();
        $selectedYearLevel = $request->get('year_level');

        // This collection will be used for the main filter dropdown
        $filteredSubjectsQuery = Subject::query();
        if ($selectedYearLevel) {
            $filteredSubjectsQuery->where('year_level', $selectedYearLevel);
        }
        $subjectsForFilterDropdown = $filteredSubjectsQuery->orderBy('descriptive_title')->get();

        // This collection is for the "Import Grades" dropdown (always all subjects)
        $allSubjectsForImport = Subject::orderBy('descriptive_title')->get();

        $subjectId = $request->get('subject_id');
        $search = $request->get('search');

        $gradesQuery = StudentSubjectLoad::with(['student', 'subject']);

        if ($subjectId) {
            $gradesQuery->where('subject_id', $subjectId);
        }

        if ($selectedYearLevel) {
            $gradesQuery->whereHas('student', function ($query) use ($selectedYearLevel) {
                $query->where('year_level', $selectedYearLevel);
            });
        }

        if ($search) {
            $gradesQuery->whereHas('student', function ($query) use ($search) {
                $query->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('middle_name', 'like', "%$search%");
           
            });
        }
            $grades = $gradesQuery->get();

    $groupedGrades = $grades->groupBy('student_id');

        $grades = $gradesQuery->paginate(10);

        return view('admin.grades.index', compact(
            'grades',
            'subjectsForFilterDropdown',
            'allSubjectsForImport',
            'yearLevels',
                    'groupedGrades',

            
            'selectedYearLevel',
            'subjectId',
            'search'
        ));
    }

    // NEW METHOD FOR AJAX
    public function getSubjectsByYearLevel(Request $request)
    {
        $yearLevel = $request->input('year_level');

        if ($yearLevel) {
            $subjects = Subject::where('year_level', $yearLevel)
                               ->orderBy('descriptive_title')
                               ->get(['id', 'descriptive_title']); // Select only needed columns
        } else {
            // If no year level is selected, return all subjects or an empty array
            $subjects = Subject::orderBy('descriptive_title')
                               ->get(['id', 'descriptive_title']);
        }

        return response()->json($subjects);
    }


public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv',
        'subject_id' => 'required|exists:subjects,id',
    ]);

    $subjectId = $request->input('subject_id');

    Excel::import(new GradesImport($subjectId), $request->file('file'));

    return redirect()->back()->with('success', 'Grades imported successfully!');
}

public function updateStatus(Request $request, $id)
{
    $grade = StudentSubjectLoad::findOrFail($id);
    $grade->status = $request->input('status');
    $grade->save();

    return back()->with('success', 'Status updated successfully.');
}
}   
