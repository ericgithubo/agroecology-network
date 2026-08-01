<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        $posts = Post::latest()->get();
        return view('admin.dashboard', compact('posts'));
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Post::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect('/admin/dashboard')->with('success', 'Post created successfully.');
    }

    public function createAdminUser()
    {
        if (User::where('email', 'admin@ruralagronet.org')->exists()) {
            return redirect('/admin/login');
        }

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ruralagronet.org',
            'password' => Hash::make('Admin123!'),
        ]);

        return redirect('/admin/login');
    }
}
