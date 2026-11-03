<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    protected $fillable = ['user_id', 'nombre', 'deporte', 'formato', 'fecha_inicio', 'estado'];

    protected $casts = ['fecha_inicio' => 'date'];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }

    public function partidos()
    {
        return $this->hasMany(Partido::class);
    }

    public function tablaPosiciones(?string $grupo = null): array
    {
        $equipos = $this->equipos;

        if ($grupo) {
            $equipos = $equipos->where('grupo', $grupo);
        }

        $tabla = [];
        foreach ($equipos as $equipo) {
            $tabla[$equipo->id] = [
                'equipo' => $equipo->nombre,
                'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0,
                'gf' => 0, 'gc' => 0, 'dg' => 0, 'pts' => 0,
            ];
        }

        $jugados = $this->partidos()->whereNotNull('goles_local')->get();

        foreach ($jugados as $partido) {
            if (! isset($tabla[$partido->local_id]) || ! isset($tabla[$partido->visitante_id])) {
                continue;
            }

            $this->sumar($tabla[$partido->local_id], $partido->goles_local, $partido->goles_visitante);
            $this->sumar($tabla[$partido->visitante_id], $partido->goles_visitante, $partido->goles_local);
        }

        usort($tabla, fn ($a, $b) => [$b['pts'], $b['dg'], $b['gf']] <=> [$a['pts'], $a['dg'], $a['gf']]);

        return $tabla;
    }

    private function sumar(array &$fila, int $favor, int $contra): void
    {
        $fila['pj']++;
        $fila['gf'] += $favor;
        $fila['gc'] += $contra;
        $fila['dg'] = $fila['gf'] - $fila['gc'];

        if ($favor > $contra) {
            $fila['pg']++;
            $fila['pts'] += 3;
        } elseif ($favor == $contra) {
            $fila['pe']++;
            $fila['pts'] += 1;
        } else {
            $fila['pp']++;
        }
    }
}