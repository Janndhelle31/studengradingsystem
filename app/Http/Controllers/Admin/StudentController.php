<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // Display a listing of the students
    public function index(Request $request)
    {
        // Start with the base query for students
        $query = Student::query()->with('user');

        // Apply search filter if there is a search term
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($query) use ($searchTerm) {
                $query->where('first_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('middle_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('year_level', 'like', '%' . $searchTerm . '%')
                    ->orWhere('section', 'like', '%' . $searchTerm . '%');
            });
        }

        // Apply year level filter if selected
        if ($request->has('year_level') && !empty($request->year_level)) {
            $query->where('year_level', $request->year_level);
        }

        // Apply gender filter if selected (NEW)
        if ($request->has('gender') && !empty($request->gender)) {
            $query->where('gender', $request->gender);
        }

        // Apply semester filter if selected
        // if ($request->has('semester') && !empty($request->semester)) {
        //     $query->where('semester', $request->semester);
        // }

        // Order and paginate results
        $students = $query->orderBy('first_name', 'asc')
            ->paginate(10000)
            ->appends($request->query());

        return view('admin.student.index', compact('students'));
    }
    
    public function create()
    {
        return view('admin.student.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'last_name' => 'required|string|max:255',
            'student_id' => 'required|string|unique:students,student_id',
            'year_level' => 'required|string|max:100',
            'section' => 'required|string|max:100',
            'gender' => 'required|string',
            'birthplace' => 'nullable|string|max:255',
            'mother' => 'nullable|string|max:255',
            'father' => 'nullable|string|max:255',
            'highschool' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'email' => $validated['email'],
            'password' => Hash::make('password'),  // default password; consider allowing input or random generation
            'user_role' => 'student',
        ]);

        Student::create([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'year_level' => $validated['year_level'],
            'student_id' => $validated['student_id'],
            'section' => $validated['section'],
            'gender' => $validated['gender'],
            'birthplace' => $validated['birthplace'] ?? null,
            'mother' => $validated['mother'] ?? null,
            'father' => $validated['father'] ?? null,
            'highschool' => $validated['highschool'] ?? null,
            'user_id' => $user->id,
        ]);

        return redirect()->route('student.index')->with('success', 'Student created successfully!');
    }

    public function show($id)
    {
        $student = Student::with(['user', 'studentSubjectLoads.subject'])->findOrFail($id);
        return view('admin.student.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.student.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'year_level' => 'required|numeric|min:1|max:12',
            'student_id' => 'required|string|max:255', 
        ]);
    
        $student = Student::findOrFail($id);
        $user = $student->user; 
    
        $student->update([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'section' => $request->section,
            'year_level' => $request->year_level,
            'student_id' => $request->student_id,
            'birthplace' => $request->birthplace,
            'mother' => $request->mother,
            'father' => $request->father,
            'highschool' => $request->highschool,
            'gender' => $request->gender,
            
        ]);
    
        $user->update([
            'student_id' => $request->student_id,
        ]);
    
        return back()->with('success', 'Student updated successfully.');
    }
    
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return back()->with('success', 'Student deleted successfully.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('file'));

            return redirect()->back()->with('success', 'Students imported successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error importing students: ' . $e->getMessage());
        }
    }
}