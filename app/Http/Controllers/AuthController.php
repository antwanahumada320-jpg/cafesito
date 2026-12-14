<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Procesa el formulario
    public function login(Request $request): RedirectResponse
    {
        // 1. VALIDACIÓN: nunca se confía en lo que envía el navegador
        $credenciales = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'Escribe un correo válido.',
            'email.max'         => 'El correo es demasiado largo.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.max'      => 'La contraseña es demasiado larga.',
        ]);

        // 2. AUTENTICACIÓN: "activo => true" bloquea a los usuarios desactivados
        $recordar = $request->boolean('recordar');

        if (Auth::attempt(
            [
                'email'    => $credenciales['email'],
                'password' => $credenciales['password'],
                'activo'   => true,
            ],
            $recordar
        )) {
            // 3. SEGURIDAD DE SESIÓN: ID nuevo al iniciar sesión (evita "session fixation")
            $request->session()->regenerate();

            // 4. Registro del último acceso (sirve para auditoría)
            $request->user()->forceFill(['ultimo_acceso' => now()])->save();

            return redirect()->intended(route('dashboard'));
        }

        // Mensaje GENÉRICO: no revela si el correo existe, si la clave falló o si el usuario está inactivo.
        return back()
            ->withErrors(['email' => 'Credenciales incorrectas o usuario inactivo.'])
            ->onlyInput('email'); // Conserva el correo escrito, nunca la clave
    }

    // Cierra la sesión
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalida la sesión actual y renueva el token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
