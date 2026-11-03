<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function store(Request $request, Torneo $torneo)
    {
        abort_if($torneo->user_id != Auth::id(), 403);

        if ($torneo->estado != 'inscripcion') {
            return redirect()->route('torneos.show', $torneo->id)
                ->with('error', 'El torneo ya inició: no se pueden agregar equipos.');
        }

        $datos = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('equipos', 'nombre')->where('torneo_id', $torneo->id),
            ],
        ]);

        $torneo->equipos()->create($datos);

        return redirect()->route('torneos.show', $torneo->id)
            ->with('exito', 'Equipo registrado.');
    }

    // Calendario de partidos de un equipo
    public function show(Equipo $equipo)
    {
        $partidos = Partido::where('local_id', $equipo->id)
            ->orWhere('visitante_id', $equipo->id)
            ->with(['local', 'visitante'])
            ->orderBy('fecha')
            ->get();

        return view('equipos.show', ['equipo' => $equipo, 'partidos' => $partidos]);
    }
}