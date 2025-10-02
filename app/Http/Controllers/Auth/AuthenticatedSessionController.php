<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Log; 

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');  // Returns the login form view
    }

    /**
     * Handle the login request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the incoming login request
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Attempt to log the user in with the provided credentials
        if (Auth::attempt($validated)) {
            // Log the user's login event
            Log::create([
                'user_id' => Auth::id(),
                'timestamp' => now(),
            ]);

            // Check user role and redirect accordingly
            if (Auth::user()->user_role == 'admin') {
                // Redirect to the admin dashboard
                return redirect()->intended('/dashboard');
            } else if (Auth::user()->user_role == 'student') {
                // Redirect to the student dashboard
                return redirect()->intended('/studentdashboard');
            } else {
                // Redirect to a default route if role is not found
                return redirect()->intended('/home');
            }
        }

        // If login fails, redirect back with an error message
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showSignUpForm()
    {
        return view('auth.signup');
    }

    public function storeSignUp(Request $request)
    {
        // Validate the input
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'student_id' => 'required|numeric|digits_between:10,15',
            'password' => 'required|string|min:8|confirmed',
        ]);
    
        // Create the new user
        $user = new User();
        $user->first_name = $request->first_name;
        $user->middle_name = $request->middle_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->student_id = $request->student_id;
        $user->password = Hash::make($request->password);
        $user->save();
    
        // Redirect with success message
        return redirect()->route('signup.form')->with('success', 'Account created successfully!');
    }
    
    /**
     * Logout the user and redirect to login page.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');  // Redirect back to login page after logging out
    }

    
}
