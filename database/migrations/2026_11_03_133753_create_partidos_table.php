<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {   
    Schema::create('partidos', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('torneo_id');
        $table->foreign('torneo_id')->references('id')->on('torneos');
        $table->unsignedBigInteger('local_id');
        $table->foreign('local_id')->references('id')->on('equipos');
        $table->unsignedBigInteger('visitante_id');
        $table->foreign('visitante_id')->references('id')->on('equipos');
        $table->integer('ronda');
        $table->string('fase');
        $table->dateTime('fecha');
        $table->unsignedInteger('goles_local')->nullable();
        $table->unsignedInteger('goles_visitante')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
