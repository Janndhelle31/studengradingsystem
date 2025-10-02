<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        // Search functionality
        $search = $request->input('search');
    
        // Fetch feedbacks, filter by search if provided
        $feedbacks = Feedback::with(['student', 'subject'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('last_name', 'LIKE', "%{$search}%");
                })->orWhereHas('subject', function ($q) use ($search) {
                    $q->where('descriptive_title', 'LIKE', "%{$search}%");
                });
            })
            ->paginate(10);
    
        return view('admin.feedback.index', compact('feedbacks'));
    }
 public function store(Request $request)
    {
        // Validate the incoming request data. The 'anonymous' field is not validated here,
        // as we will check for its existence instead.
        $validatedData = $request->validate([
            'satisfaction' => 'required|string|max:255',
            'comments' => 'nullable|string',
        ]);

        // Determine the student ID. It will be 0 if the 'anonymous' checkbox was checked,
        // otherwise it will be the student's ID or null if not authenticated.
        $studentId = null;
        if ($request->has('anonymous')) {
            $studentId = 0;
        } elseif (Auth::user() && Auth::user()->student) {
            $studentId = Auth::user()->student->id;
        }

        // Create a new Feedback record.
        Feedback::create([
            'student_id' => $studentId,
            'satisfaction' => $validatedData['satisfaction'],
            'comments' => $validatedData['comments'],
        ]);

        // Return a JSON response to confirm success.
        return response()->json(['message' => 'Thank you for your feedback!']);
    }
       public function show(Feedback $feedback)
    {
        // The $feedback variable is automatically provided by Laravel's Route Model Binding,
        // which finds the Feedback entry with the matching ID from the URL.
        return view('admin.feedback.show', compact('feedback'));
    }

}
