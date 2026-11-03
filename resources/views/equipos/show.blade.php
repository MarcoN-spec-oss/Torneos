@extends('layouts.torneos')

@section('titulo', $equipo->nombre)

@section('contenido')
    <h1 class="h3">Calendario de {{ $equipo->nombre }}</h1>

    @include('partials.tabla-partidos', ['partidos' => $partidos, 'editable' => false])

    <a href="{{ route('torneos.show', $equipo->torneo_id) }}">Volver al torneo</a>
@endsection