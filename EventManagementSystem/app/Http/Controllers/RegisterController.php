<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;

class RegisterController extends Controller
{
    public function Register()
    {
        // Show the login.blade.php with signup as default
        return view('Website.register');
    }

    public function RegisterUser(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:registers,email',
            'department' => 'required|string|max:100',
            'enrollment_id' => 'required|string|max:50|unique:registers,enrollment_id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'enrollment_id' => $request->enrollment_id,
            'password' => bcrypt($request->password),
            'role' => 'participant',
        ]);

        // Redirect to a specific route with a success message
        return redirect('/')->with('success', 'Registration successful! Please log in.');
    }

    
    public function Login()
    {
        // Show the login.blade.php with signin as default
        return view('Website.login');
    }

    public function LoginUser(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
        ]);

        $user = Register::where('email', $request->email)->first();

        if ($user && password_verify($request->password, $user->password)) {
            // Store user information in session
            session(['LoggedUser' => $user->id, 'UserRole' => $user->role , 'UserName' => $user->name]);

            // Redirect based on user role
            if ($user->role === 'admin') {
                return redirect('/adminpanel')->with('success', 'Admin Login successful!');
            }
             else if ($user->role === 'organizer') {
                return redirect('/organizer')->with('success', 'Organizer Login successful!');
            }
             else if ($user->role === 'participant') {
                return redirect('/')->with('success', 'Participant Login successful!');
            }
             else {
                return redirect('/')->with('success', 'Login successful!');
            }
        } else {
            return back()->with('fail', 'Invalid Email or Password.');
        }
    }

    public function Admin(){
        if (session('UserRole') !== 'admin') {
            return redirect('/')->with('fail', 'Unauthorized access.');
        }
        return view('Admin.dashboard');
    }

    public function Organizer(){
        if (session('UserRole') !== 'organizer') {
            return redirect('/')->with('fail', 'Unauthorized access.');
        }
        return view('Organizers.dashboard');
    }

    public function Participant(){
        if (session('UserRole') !== 'participant') {
            return redirect('/')->with('fail', 'Unauthorized access.');
        }
        return view('Participant.dashboard');
    }

    // Logout Function

    function logout(){
        session()->flush();

        return redirect('/');
    }
}