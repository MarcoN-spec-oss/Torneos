<?php

namespace Database\Seeders;

use App\Models\Torneo;
use App\Models\User;
use App\Services\FixtureService;
use Illuminate\Database\Seeder;

class TorneoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
        TorneoSeeder::class,
        ]);

        $organizador = User::factory()->create([
            'name'  => 'Organizador',
            'email' => 'organizador@example.com',
        ]);

        $torneo = Torneo::create([
            'user_id'      => $organizador->id,
            'nombre'       => 'Copa UDH 2026',
            'deporte'      => 'Fútbol',
            'formato'      => 'liga',
            'fecha_inicio' => now()->addDays(3)->toDateString(),
        ]);

        foreach (['Ingeniería', 'Derecho', 'Contabilidad', 'Medicina'] as $nombre) {
            $torneo->equipos()->create(['nombre' => $nombre]);
        }

        (new FixtureService())->generar($torneo);

        foreach ($torneo->partidos()->where('ronda', 1)->get() as $partido) {
            $partido->update([
                'goles_local'     => rand(0, 4),
                'goles_visitante' => rand(0, 4),
            ]);
        }
    }
}