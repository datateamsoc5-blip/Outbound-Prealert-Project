<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;

class LoginController
{
    public function showLoginForm()
    {
        return inertia('Auth/Login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'ops_id' => 'required|string|exists:users,ops_id',
            'password' => 'required|string',
        ]);

        $user = User::where('ops_id', $request->ops_id)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'ops_id' => ['The provided credentials are incorrect.'],
            ]);
        }

        if ($user->provider !== 'ops') {
            throw ValidationException::withMessages([
                'ops_id' => ['This account is not a Backroom account.'],
            ]);
        }

        Auth::login($user);

        return $this->authenticatedResponse($user);
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        // Check if email is in allowlist (you can store this in env or DB)
        $allowedEmails = config('auth.allowed_fte_emails', []);
        if (!in_array($googleUser->email, $allowedEmails)) {
            throw ValidationException::withMessages([
                'email' => ['Your email is not authorized to access this application.'],
            ]);
        }

        $user = User::updateOrCreate(
            ['email' => $googleUser->email],
            [
                'name' => $googleUser->name,
                'provider' => 'google',
                'role' => 'FTE', // or determine from allowlist
            ]
        );

        Auth::login($user);

        return $this->authenticatedResponse($user);
    }

    protected function authenticatedResponse($user)
    {
        if ($user->must_change_password) {
            // Redirect to password change page
            return redirect()->route('password.change');
        }

        // Redirect based on role
        $role = $user->role;
        if (in_array($role, ['Ops Coor', 'Data Team'])) {
            return redirect()->intended('/dashboard');
        } elseif ($role === 'FTE') {
            return redirect()->intended('/dashboard');
        }

        // Default redirect
        return redirect()->intended('/dashboard');
    }

    public function showChangePasswordForm()
    {
        return inertia('Auth/ChangePassword');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
            'must_change_password' => false,
        ]);

        return redirect()->route('dashboard');
    }
}