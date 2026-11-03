<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    protected $fillable = [
        'torneo_id', 'local_id', 'visitante_id', 'ronda', 'fase',
        'fecha', 'goles_local', 'goles_visitante',
    ];

    protected $casts = ['fecha' => 'datetime'];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function local()
    {
        return $this->belongsTo(Equipo::class, 'local_id');
    }

    public function visitante()
    {
        return $this->belongsTo(Equipo::class, 'visitante_id');
    }
}