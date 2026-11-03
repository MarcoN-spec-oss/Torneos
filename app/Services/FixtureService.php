<?php

namespace App\Services;

use App\Models\Partido;
use App\Models\Torneo;

class FixtureService
{
    public function generar(Torneo $torneo): ?string
    {
        $equipos = $torneo->equipos;
        $total = $equipos->count();

        if ($total < 2) {
            return 'Se necesitan al menos 2 equipos para generar el fixture.';
        }

        if ($torneo->formato == 'eliminacion' && ($total & ($total - 1)) != 0) {
            return 'En eliminación directa el número de equipos debe ser 2, 4, 8, 16...';
        }

        $torneo->partidos()->delete();

        if ($torneo->formato == 'liga') {
            $this->crearLiga($torneo, $equipos->pluck('id')->all(), 'Jornada');
        } elseif ($torneo->formato == 'grupos') {
            $this->crearGrupos($torneo);
        } else {
            $ids = $equipos->pluck('id')->shuffle()->values()->all();
            $this->crearRonda($torneo, $ids, 1);
        }

        $torneo->update(['estado' => 'en_curso']);

        return null;
    }

    // Eliminación directa: crea la siguiente ronda con los ganadores
    public function avanzar(Torneo $torneo): ?string
    {
        if ($torneo->formato != 'eliminacion' || $torneo->estado != 'en_curso') {
            return 'No hay ninguna ronda que avanzar.';
        }

        $ultima = $torneo->partidos()->max('ronda');
        $partidos = $torneo->partidos()->where('ronda', $ultima)->get();

        if ($partidos->contains(fn ($p) => is_null($p->goles_local))) {
            return 'Aún hay partidos sin resultado en la ronda actual.';
        }

        if ($partidos->contains(fn ($p) => $p->goles_local == $p->goles_visitante)) {
            return 'En eliminación directa no puede haber empates. Corrige el resultado.';
        }

        $ganadores = $partidos
            ->map(fn ($p) => $p->goles_local > $p->goles_visitante ? $p->local_id : $p->visitante_id)
            ->values()
            ->all();

        if (count($ganadores) == 1) {
            $torneo->update(['estado' => 'finalizado']);

            return null;
        }

        $this->crearRonda($torneo, $ganadores, $ultima + 1);

        return null;
    }

    private function crearLiga(Torneo $torneo, array $ids, string $prefijo): void
    {
        foreach ($this->roundRobin($ids) as $indice => $partidos) {
            foreach ($partidos as [$local, $visitante]) {
                Partido::create([
                    'torneo_id'    => $torneo->id,
                    'local_id'     => $local,
                    'visitante_id' => $visitante,
                    'ronda'        => $indice + 1,
                    'fase'         => $prefijo . ' ' . ($indice + 1),
                    'fecha'        => $torneo->fecha_inicio->copy()->addDays($indice * 7)->setTime(15, 0),
                ]);
            }
        }
    }

    private function crearGrupos(Torneo $torneo): void
    {
        $equipos = $torneo->equipos;
        $numGrupos = (int) ceil($equipos->count() / 4);

        foreach ($equipos->values() as $i => $equipo) {
            $equipo->update(['grupo' => chr(65 + $i % $numGrupos)]); // A, B, C...
        }

        foreach ($torneo->equipos()->get()->groupBy('grupo') as $grupo => $miembros) {
            $this->crearLiga($torneo, $miembros->pluck('id')->all(), 'Grupo ' . $grupo . ' - Jornada');
        }
    }

    private function crearRonda(Torneo $torneo, array $ids, int $ronda): void
    {
        $fase = match (count($ids)) {
            2 => 'Final',
            4 => 'Semifinal',
            8 => 'Cuartos de final',
            default => 'Ronda ' . $ronda,
        };

        for ($i = 0; $i < count($ids); $i += 2) {
            Partido::create([
                'torneo_id'    => $torneo->id,
                'local_id'     => $ids[$i],
                'visitante_id' => $ids[$i + 1],
                'ronda'        => $ronda,
                'fase'         => $fase,
                'fecha'        => $torneo->fecha_inicio->copy()->addDays(($ronda - 1) * 7)->setTime(15, 0),
            ]);
        }
    }

    private function roundRobin(array $ids): array
    {
        if (count($ids) % 2 == 1) {
            $ids[] = null; // descanso si el número de equipos es impar
        }

        $n = count($ids);
        $rondas = [];

        for ($r = 0; $r < $n - 1; $r++) {
            $partidos = [];

            for ($i = 0; $i < intdiv($n, 2); $i++) {
                $local = $ids[$i];
                $visitante = $ids[$n - 1 - $i];

                if ($local !== null && $visitante !== null) {
                    $partidos[] = [$local, $visitante];
                }
            }

            $rondas[] = $partidos;

            $ultimo = array_pop($ids);
            array_splice($ids, 1, 0, [$ultimo]); // el primero queda fijo y los demás rotan
        }

        return $rondas;
    }
}