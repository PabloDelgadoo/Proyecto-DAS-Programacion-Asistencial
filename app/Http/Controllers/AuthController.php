<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Rules\RutValido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route(
                Auth::user()->rol === 'Administrador' ? 'dashboard' : 'mi-cumplimiento'
            );
        }

        return view('login');
    }

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email|max:100',
        'password' => 'required|string|max:100',
    ], [
        'email.required' => 'Ingresa tu correo electrónico.',
        'email.email' => 'Ingresa un correo electrónico válido.',
        'email.max' => 'El correo no puede tener más de 100 caracteres.',
        'password.required' => 'Ingresa tu contraseña.',
        'password.max' => 'La contraseña no puede tener más de 100 caracteres.',
    ]);

    $llave = Str::lower((string) $request->input('email')) . '|' . $request->ip();

    if (RateLimiter::tooManyAttempts($llave, 5)) {
        $segundos = RateLimiter::availableIn($llave);

        return back()
            ->withInput($request->only('email'))
            ->with('error', "Demasiados intentos fallidos. Intenta nuevamente en {$segundos} segundos.");
    }

    // La contraseña inicial es el RUT (el usuario puede cambiarla en "Mi perfil").
    // Se prueba tal como se escribió y, si no calza, con el formato del RUT
    // (12345678-9), por si se escribió con puntos.
    $intentos = array_unique([
        $request->password,
        RutValido::formatear($request->password),
    ]);

    // Una cuenta desactivada no puede iniciar sesión, aunque la clave sea correcta.
    $usuario = Usuario::where('email', $request->email)->first();

    if ($usuario && !$usuario->estado) {
        foreach ($intentos as $clave) {
            if (Hash::check($clave, $usuario->password)) {
                RateLimiter::hit($llave, 60);

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Tu cuenta está desactivada. Contacta al administrador.');
            }
        }
    }

    foreach ($intentos as $clave) {
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $clave,
            'estado' => true,
        ])) {
            RateLimiter::clear($llave);
            $request->session()->regenerate();

            return redirect()->route(
                Auth::user()->rol === 'Administrador' ? 'dashboard' : 'mi-cumplimiento'
            );
        }
    }

    RateLimiter::hit($llave, 60);

    return back()
        ->withInput($request->only('email'))
        ->with('error', 'Correo electrónico o contraseña incorrectos.');
}


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}