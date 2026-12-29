<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->must_change_password) {
                return redirect()->route('password.change');
            }

            return redirect()->route('trips.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));

        if (
            strlen($credentials['password']) <= 72 &&
            ! str_contains($credentials['password'], "\0") &&
            Auth::attempt($credentials)
        ) {

            $request->session()->regenerate();

            if (Auth::user()->must_change_password) {
                return redirect()->route('password.change');
            }

            return redirect()->route('trips.index');
        }

        return back()->withErrors([
            'email' => 'E-mail ou senha inválidos.',
        ])->onlyInput('email');
    }

    public function showChangePassword()
    {
        if (! Auth::user()->must_change_password) {
            return redirect()->route('trips.index');
        }

        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Informe uma nova senha.',
            'password.min' => 'A senha deve possuir pelo menos 8 caracteres.',
            'password.confirmed' => 'As senhas não coincidem.',
        ]);

        $user = $request->user();

        if (! $user->must_change_password) {
            return redirect()->route('trips.index');
        }

        if (strlen($validated['password']) > 72) {
            return back()->withErrors([
                'password' => 'A senha deve possuir no máximo 72 bytes.',
            ]);
        }

        if (str_contains($validated['password'], "\0")) {
            return back()->withErrors([
                'password' => 'A senha contém um caractere inválido.',
            ]);
        }

        if (Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'A nova senha deve ser diferente da senha temporária.',
            ]);
        }

        $user->password = Hash::make($validated['password']);
        $user->must_change_password = false;
        $user->save();

        $request->session()->regenerate();

        return redirect()->route('trips.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
