<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function index()
    {
        return view('auth.login');
    }
    
    // temp login logic
public function login(Request $request)
{
    $request->validate([
        'phone' => 'required',
        'password' => 'required'
    ]);

    if (Auth::attempt([
        'phone' => $request->phone,
        'password' => $request->password,
        'status' => 1
    ])) {

        $user = Auth::user();

        if ($user->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }

        if ($user->role === 'sales') {
            return redirect()->route('sales.dashboard');
        }

        Auth::logout();
        return back()->with('error', 'Unauthorized access');
    }

    return back()->with('error', 'Invalid phone number or password');
}

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()
        ->route('login')
        ->with('success', 'Logged out successfully');
}


}
