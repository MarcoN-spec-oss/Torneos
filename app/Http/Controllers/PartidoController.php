<?php

namespace App\Http\Controllers;

use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartidoController extends Controller
{
    public function update(Request $request, Partido $partido)
    {
        abort_if($partido->torneo->user_id != Auth::id(), 403);

        $datos = $request->validate([
            'goles_local'     => ['required', 'integer', 'min:0'],
            'goles_visitante' => ['required', 'integer', 'min:0'],
        ]);

        $partido->update($datos);

        return redirect()->route('torneos.show', $partido->torneo_id)
            ->with('exito', 'Resultado registrado.');
    }
}