<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProfileController extends Controller
{
    // ✅ Show profile page
    // GET /profile
    public function show()
    {
        $user = Auth::user();

        $posts = $user->posts()->latest()->get()->map(function ($post) use ($user) {
            // ✅ Manually attach user to each post
            // So Card.vue can use post.user.name
            $post->setRelation('user', $user);
            $post->human_date = $post->created_at->diffForHumans();

            return $post;
        });

        return Inertia::render('Profile/Show', [
            'user' => $user,
            'posts' => $posts,
        ]);
    }

    // ✅ Show edit profile form
    // GET /profile/edit
    public function edit()
    {
        return Inertia::render('Profile/Edit', [
            'user' => Auth::user(),
        ]);
    }

    // ✅ Update name, email, avatar
    // PUT /profile
    public function update(Request $request)
    {
        // Auth::user() gets logged in user
        $user = Auth::user();

        // Validate the incoming data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],

            // unique:users,email means email must be unique in users table
            // ignore($user->id) means ignore current user's own email
            // (so they can keep same email without getting unique error!)
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],

            'avatar' => ['nullable', 'image', 'max:5120'],
        ]);

        $avatarPath = $user->avatar;

        // If new avatar uploaded
        if ($request->hasFile('avatar')) {
            // Delete old avatar from storage if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Store new avatar in avatars folder
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        // If user wants to remove avatar
        if ($request->input('remove_avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = null;
        }

        // Update user in database
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'avatar' => $avatarPath,
        ]);

        return to_route('profile.show')->with('success', 'Profile updated successfully!');
    }

    // ✅ Update password
    // PUT /profile/password
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            // current_password is a Laravel built in rule!
            // It checks if the entered password matches current password
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // confirmed means password_confirmation field must match password
        ]);

        // Hash::make() encrypts the password before saving
        // NEVER save plain text passwords!
        $user->update([
            'password' => $request->password, // casts handles hashing!
        ]);

        return to_route('profile.show')->with('success', 'Password updated successfully!');
    }
}
