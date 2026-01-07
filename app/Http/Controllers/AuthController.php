<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Muestra la vista de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesa el login
    public function login(Request $request)
    {
        // 1. Validar datos
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. Intentar autenticar (Auth::attempt encripta y compara solo)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirigir al dashboard
            return redirect()->intended('dashboard');
        }

        // 3. Si falla
        return back()->withErrors([
            'username' => 'Las credenciales proporcionadas no coinciden.',
        ])->onlyInput('username');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}