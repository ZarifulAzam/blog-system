<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogOutController extends Controller
{
    public function destroy(Request $request)
    {
        // Step 1: Logout the user
        Auth::logout();

        // Step 2: Invalidate the session
        $request->session()->invalidate();

        // Step 3: Regenerate CSRF token
        $request->session()->regenerateToken();

        // Step 4: Redirect to Welcome page
        return to_route('home');
    }
}
