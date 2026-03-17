<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    // Show login form
    public function create()
    {
        return Inertia::render('Auth/Login'); // resources/js/pages/Auth/Login.vue
    }

    // Handle login
    public function store(Request $request)
    {
        // Step 1: Validate
        // email must exist, password must exist
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Step 2: Attempt login
        // if credentials are correct, log the user in
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {
            // Step 3: Regenerate session
            $request->session()->regenerate();

            // Step 4: Redirect to posts
            return to_route('posts.index');
        }

        // Step 5: If login fails
        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }
}
