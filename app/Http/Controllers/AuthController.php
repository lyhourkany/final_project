<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller    
{
    public function showLogin()     
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');    // Redirect authenticated users to the dashboard 
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([     // check the private details
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {  // Attempt to authenticate the user with the provided credentials
            $user = Auth::user();

            if (!$user->is_active) {   // Check if the user account is active
                Auth::logout();
                $request->session()->invalidate();  // delete session protect the session fixation attack
                $request->session()->regenerateToken(); // regenerate CSRF token to prevent CSRF attacks
                return back()->withErrors([
                    'email' => 'Your librarian account has been disabled by Administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard')) // take user to the dashboard after successful login
                ->with('success', 'Logged in successfully! Hello, ' . $user->name . '.');
        }

        return back()->withErrors([ 
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email'); //email only
    }

    public function showRegister() 
    {
        if (Auth::check()) {  // take the user to the register dashboard
            return redirect()->route('dashboard');
        }
        return view('auth.register'); 
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'student_id' => ['required', 'string', 'max:50', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'student_id' => $validated['student_id'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'student',
            'is_active' => true,
        ]);

        Auth::login($user); // Log the user in after successful registration

        return redirect()->route('dashboard')
            ->with('success', 'Registration successful! Welcome to the Library Management System.');
    }

    public function logout(Request $request)
    {
        Auth::logout(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
