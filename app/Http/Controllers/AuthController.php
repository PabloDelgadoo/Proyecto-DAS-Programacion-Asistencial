<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
        // Puedes consultar tus registros de Eloquent:
        $totalActual = 5; 
        $totalMeta = 10;
    return view('consultas', compact('totalActual', 'totalMeta'));
    } 


public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email|max:100',
        'password' => 'required|string|max:12',
    ], [
        'email.required' => 'Ingresa tu correo electrónico.',
        'email.email' => 'Ingresa un correo electrónico válido.',
        'email.max' => 'El correo no puede tener más de 100 caracteres.',
        'password.required' => 'Ingresa tu contraseña (RUT).',
        'password.max' => 'La contraseña (RUT) no puede tener más de 12 caracteres.',
    ]);

    // La contraseña es el RUT. Se prueba tal como se escribió y, si no calza,
    // con el formato en que se guarda (12345678-9), por si se escribió con puntos.
    $intentos = array_unique([
        $request->password,
        \App\Rules\RutValido::formatear($request->password),
    ]);

    foreach ($intentos as $clave) {
        if (Auth::attempt(['email' => $request->email, 'password' => $clave])) {
            $request->session()->regenerate();

            return redirect('/dashboard');
        }
    }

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