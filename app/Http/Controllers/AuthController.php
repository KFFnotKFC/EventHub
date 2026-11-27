<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(string $role)
    {
        abort_unless(
            in_array($role, ['admin', 'organizer', 'participant']),
            404
        );

        return view('auth.login', compact('role'));
    }

    public function login(Request $request, string $role)
    {
        abort_unless(
            in_array($role, ['admin', 'organizer', 'participant']),
            404
        );

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = $role;
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route($role . '.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email, password, atau jenis akses tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
