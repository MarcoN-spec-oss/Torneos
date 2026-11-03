<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $fillable = ['torneo_id', 'nombre', 'grupo'];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
}
