<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
        ]);

        // Create member profile
        Member::create([
            'user_id' => $user->id,
            'member_id' => 'MEM' . str_pad($user->id, 6, '0', STR_PAD_LEFT),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'membership_date' => now(),
            'status' => 'active',
        ]);

        // Log the user in
        auth()->login($user);

        return redirect()->route('member.dashboard')->with('success', 'Registration successful!');
    }
}
