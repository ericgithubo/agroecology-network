<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display the admin login page.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {

            return back()
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /**
     * Admin dashboard.
     */
    public function dashboard()
    {
        return view('admin.dashboard', [

            'posts' => Post::latest()->take(5)->get(),

            'totalPosts' => Post::count(),

            'publishedPosts' => Post::where('status', 'published')->count(),

            'draftPosts' => Post::where('status', 'draft')->count(),

        ]);
    }

    /**
     * Logout administrator.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Create the default administrator.
     */
    public function createAdminUser()
    {
        if (User::where('email', 'admin@ruralagronet.org')->exists()) {

            return redirect()
                ->route('admin.login')
                ->with('success', 'Administrator already exists.');
        }

        User::create([

            'name' => 'Admin User',

            'email' => 'admin@ruralagronet.org',

            'password' => Hash::make('Admin123!'),

        ]);

        return redirect()
            ->route('admin.login')
            ->with('success', 'Administrator created successfully.');
    }
}