<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Services\FixtureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TorneoController extends Controller
{
    public function index()
    {
        $torneos = Torneo::orderBy('fecha_inicio', 'desc')->get();

        return view('torneos.index', ['torneos' => $torneos]);
    }

    public function create()
    {
        return view('torneos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'       => ['required', 'string', 'max:100'],
            'deporte'      => ['required', 'string', 'max:50'],
            'formato'      => ['required', 'in:liga,eliminacion,grupos'],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $datos['user_id'] = Auth::id();

        $torneo = Torneo::create($datos);

        return redirect()->route('torneos.show', $torneo->id)
            ->with('exito', 'Torneo creado. Ahora registra los equipos.');
    }

    public function show(Torneo $torneo)
    {
        $equipos = $torneo->equipos;
        $partidos = $torneo->partidos()->with(['local', 'visitante'])->orderBy('fecha')->orderBy('id')->get();

        $tablas = [];
        if ($torneo->formato == 'liga') {
            $tablas['Tabla de posiciones'] = $torneo->tablaPosiciones();
        } elseif ($torneo->formato == 'grupos') {
            foreach ($equipos->pluck('grupo')->filter()->unique()->sort() as $grupo) {
                $tablas['Grupo ' . $grupo] = $torneo->tablaPosiciones($grupo);
            }
        }

        return view('torneos.show', [
            'torneo'   => $torneo,
            'equipos'  => $equipos,
            'partidos' => $partidos,
            'tablas'   => $tablas,
            'editable' => Auth::check() && Auth::id() == $torneo->user_id,
        ]);
    }

    public function generarFixture(Torneo $torneo, FixtureService $fixture)
    {
        abort_if($torneo->user_id != Auth::id(), 403);

        if ($torneo->estado != 'inscripcion') {
            return redirect()->route('torneos.show', $torneo->id)
                ->with('error', 'El fixture ya fue generado.');
        }

        $error = $fixture->generar($torneo);

        return redirect()->route('torneos.show', $torneo->id)
            ->with($error ? 'error' : 'exito', $error ?? 'Fixture generado correctamente.');
    }

    public function avanzarRonda(Torneo $torneo, FixtureService $fixture)
    {
        abort_if($torneo->user_id != Auth::id(), 403);

        $error = $fixture->avanzar($torneo);

        return redirect()->route('torneos.show', $torneo->id)
            ->with($error ? 'error' : 'exito', $error ?? 'Ronda actualizada correctamente.');
    }
}
