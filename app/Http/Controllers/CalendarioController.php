<?php

namespace App\Http\Controllers;

use App\Models\Torneo;

class CalendarioController extends Controller
{
    public function index()
    {
        $torneos = Torneo::orderBy('fecha_inicio', 'desc')->get();
        return view('torneos.calendario', compact('torneos'));
    }
}