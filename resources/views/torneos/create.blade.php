@extends('layouts.torneos')

@section('titulo', 'Nuevo torneo')

@section('contenido')
    <h1 class="h3 mb-3">Nuevo torneo</h1>

    <form method="POST" action="{{ route('torneos.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}">
        </div>

        <div class="mb-3">
            <label for="deporte" class="form-label">Deporte</label>
            <input type="text" id="deporte" name="deporte" class="form-control" value="{{ old('deporte') }}" placeholder="Fútbol, tenis, eSports...">
        </div>

        <div class="mb-3">
            <label for="formato" class="form-label">Formato</label>
            <select id="formato" name="formato" class="form-select">
                @foreach (['liga' => 'Round-robin (todos contra todos)', 'eliminacion' => 'Eliminación directa', 'grupos' => 'Fase de grupos'] as $valor => $texto)
                    <option value="{{ $valor }}" {{ old('formato') == $valor ? 'selected' : '' }}>{{ $texto }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha_inicio" class="form-label">Fecha de inicio</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
        </div>

        <button type="submit" class="btn btn-primary">Crear torneo</button>
    </form>
@endsection
