<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'district' => 'required|string|max:255',
            'user_type' => 'required|in:buyer,farmers',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'district' => $request->district,
            'user_type' => $request->user_type,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('home')->with('success', 'Registration successful! Please log in.');
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'nullable',
        'phone' => 'nullable',
        'password' => 'required',
    ]);

    // Try login using EMAIL first (if provided)
    if ($request->email) {
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
    }

    // Try login using PHONE (if provided)
    if ($request->phone) {
        if (Auth::attempt([
            'phone' => $request->phone,
            'password' => $request->password
        ])) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
    }

    return back()->withErrors([
        'email' => 'Invalid login details',
        'phone' => 'Invalid login details',
    ]);
}
}
