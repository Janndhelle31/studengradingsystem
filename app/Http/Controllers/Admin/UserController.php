<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::leftJoin('students', 'users.id', '=', 'students.user_id')
            ->select('users.*', 'students.first_name', 'students.last_name', 
            'students.middle_name', 
            'students.year_level', 
            'students.section', 
            'students.program_enrolled')
            ->orderBy('students.first_name', 'asc')
            ->paginate(20);
    
        return view('admin.user.index', compact('users'));
    }
    
    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'username'     => 'required|string|max:255|unique:users,username',
            'user_role'    => 'required|in:admin,teacher,student',
            'year_level'   => 'nullable|string|max:255', 
            'section'      => 'nullable|string|max:255', 
        ]);
    
        $user = User::create([
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => bcrypt($request->password),
            'user_role' => $request->user_role,
        ]);
    
        if ($request->user_role === 'student') {
            Student::create([
                'user_id'     => $user->id,
                'first_name'  => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name'   => $request->last_name,
                'year_level'  => $request->year_level,
                'section'     => $request->section,
            ]);
        }
    
        return back()->with('success', 'User created successfully!');
    }
    
    public function edit($id)
    {
        $user = User::with('student')->findOrFail($id); 
        return view('admin.user.edit', compact('user'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'email'        => 'required|email|unique:users,email,' . $id,
            'username'     => 'required|string|max:255|unique:users,username,' . $id,
            'password'     => 'nullable|string|min:8|confirmed', 
            'user_role'    => 'required|in:admin,teacher,student',
            'year_level'   => 'nullable|string|max:255', 
            'section'      => 'nullable|string|max:255', 
        ]);
    
        $user = User::findOrFail($id);
        $user->update([
            'username'  => $request->username,
            'email'     => $request->email,
            'user_role' => $request->user_role,
        ]);
    
        if ($request->filled('password')) {
            $user->update([
                'password' => bcrypt($request->password),
            ]);
        }
    
    
        return back()->with('success', 'User updated successfully!');
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully!');
    }
}
