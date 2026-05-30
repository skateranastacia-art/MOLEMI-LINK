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
        'name'      => 'required|string|max:255',
        'email'     => 'nullable|email|unique:users,email',
        'phone'     => 'required|digits:8|unique:users,phone',
        'district'  => 'required|string|max:255',
        'user_type' => 'required|in:buyer,farmers',
        'password'  => [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/[A-Z]/',      // at least one uppercase letter
            'regex:/[0-9]/',      // at least one number
            'regex:/[@$!%*#?&]/', // at least one special character
        ],
    ],
    [   
         'phone.digits'   => 'Please enter exactly 8 digits (without the +267 prefix).',
        'phone.unique'   => 'This phone number is already registered.',
        'password.regex' => 'Password must contain at least one uppercase letter, one number, and one special character (@$!%*#?&).',
    ]);

    User::create([
        'name'      => $request->name,
        'email'     => $request->email,
        'phone'     => '+267' . $request->phone,
        'district'  => $request->district,
        'user_type' => $request->user_type,
        'password'  => Hash::make($request->password),
    ]);

    return redirect()->route('register')
        ->with('success', 'Registration successful!');
}
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'nullable',
            'phone'    => 'nullable',
            'password' => 'required',
        ]);

        // Try login using EMAIL first
        if ($request->email) {
            if (Auth::attempt([
                'email'    => $request->email,
                'password' => $request->password,
            ])) {
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
        }

        // Try login using PHONE
        if ($request->phone) {
            if (Auth::attempt([
                'phone'    => $request->phone,
                'password' => $request->password,
            ])) {
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid login details.',
            'phone' => 'Invalid login details.',
        ]);
    }
}