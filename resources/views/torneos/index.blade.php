@extends('layouts.torneos')

@section('titulo', 'Torneos')

@section('contenido')
    <h1 class="h3 mb-3">Torneos</h1>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Deporte</th>
                    <th>Formato</th>
                    <th>Inicio</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($torneos) && $torneos->count() > 0)
                    @foreach($torneos as $torneo)
                        <tr>
                            <td><a href="{{ route('torneos.show', $torneo->id) }}">{{ $torneo->nombre }}</a></td>
                            <td>{{ $torneo->deporte }}</td>
                            <td>{{ $torneo->formato }}</td>
                            <td>{{ \Carbon\Carbon::parse($torneo->fecha_inicio)->format('d/m/Y') }}</td>
                            <td>{{ $torneo->estado }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5">Aún no hay torneos registrados.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection