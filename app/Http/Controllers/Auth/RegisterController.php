<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class RegisterController extends Controller
{
    // Show register form
    public function create()
    {
        return Inertia::render('Auth/Register');
    }

    // Save new user
    public function store(Request $request)
    {
        // Step 1: Validate the data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Step 2: Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Step 3: Log the user in automatically
        Auth::login($user);

        // Step 4: Redirect to posts page with welcome message
        return to_route('posts.index')->with('success', 'Welcome '.$user->name.'! 🎉');
    }
}
