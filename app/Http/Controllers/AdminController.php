<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard with system analytics
     */
    public function dashboard()
    {
        $totalCars = Car::count();
        $totalUsers = User::count();
        $totalMessages = ContactMessage::count();
        $adminUsers = User::where('role', 'admin')->count();

        $cars = Car::all();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $users = User::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'totalUsers',
            'totalMessages',
            'adminUsers',
            'cars',
            'recentMessages',
            'users'
        ));
    }

    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check if user exists and has admin role
        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user || $user->role !== 'admin') {
            return back()->withErrors([
                'email' => 'The provided credentials do not match an admin account.',
            ])->onlyInput('email');
        }

        // Attempt authentication
        if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Welcome to Admin Panel!');
        }

        return back()->withErrors([
            'password' => 'The provided password is incorrect.',
        ]);
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    /**
     * Show all contact messages
     */
    public function messages()
    {
        $messages = ContactMessage::latest()->get();
        return view('admin.messages', compact('messages'));
    }
}
