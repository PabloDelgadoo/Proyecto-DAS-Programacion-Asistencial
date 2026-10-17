<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MisConsultasController extends Controller
{
        public function index()
    {
        return view('misConsultas');
    }
}
