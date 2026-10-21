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
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
    ])) {
        $request->session()->regenerate();

        return redirect('/dashboard');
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