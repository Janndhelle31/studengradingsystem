<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller {
    
public function login(Request $request) {
    $user = User::where('id_number', $request->id_number)->first();
    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors(['error' => 'Invalid credentials']);
    }

    // Generate and send OTP
    $otp = rand(100000, 999999);
    $user->update(['otp_code' => $otp]);

    // Here, implement SMS or email sending logic for OTP

    return view('auth.verify-otp', ['user' => $user]);
}
}