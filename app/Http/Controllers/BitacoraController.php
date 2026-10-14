<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class BitacoraController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        return view('bitacora', compact('usuarios'));
    }
}
