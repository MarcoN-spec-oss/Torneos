@extends('layouts.torneos')

@section('titulo', $torneo->nombre)

@section('head')
    @if (! $editable)
        <meta http-equiv="refresh" content="30">
    @endif
@endsection

@section('contenido')
    <h1 class="h3">{{ $torneo->nombre }}</h1>
    <p class="text-muted">
        {{ $torneo->deporte }} · Formato: {{ $torneo->formato }} ·
        Inicio: {{ $torneo->fecha_inicio->format('d/m/Y') }} · Estado: {{ $torneo->estado }}
    </p>

    @if ($editable)
        <form method="POST" action="{{ route('torneos.notificaciones', $torneo->id) }}" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                Recordatorios por correo: {{ $torneo->notificaciones ? 'activados (pulsa para desactivar)' : 'desactivados (pulsa para activar)' }}
            </button>
        </form>
    @endif

    <h2 class="h5 mt-4">Equipos ({{ $equipos->count() }})</h2>

    @if ($editable && $torneo->estado == 'inscripcion')
        <form method="POST" action="{{ route('equipos.store', $torneo->id) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-3">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre del equipo o participante" value="{{ old('nombre') }}">
            </div>
            <div class="col-md-4">
                <input type="text" name="integrantes" class="form-control" placeholder="Integrantes (opcional)" value="{{ old('integrantes') }}">
            </div>
            <div class="col-md-3">
                <input type="email" name="correo_contacto" class="form-control" placeholder="Correo de contacto (opcional)" value="{{ old('correo_contacto') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Agregar</button>
            </div>
        </form>
    @endif

    <ul>
        @forelse ($equipos as $equipo)
            <li>
                <a href="{{ route('equipos.show', $equipo->id) }}">{{ $equipo->nombre }}</a>
                @if ($equipo->grupo)
                    (Grupo {{ $equipo->grupo }})
                @endif
                @if ($equipo->integrantes)
                    <span class="text-muted">· {{ $equipo->integrantes }}</span>
                @endif
            </li>
        @empty
            <li>Aún no hay equipos registrados.</li>
        @endforelse
    </ul>

    @if ($editable && $torneo->estado == 'inscripcion')
        <form method="POST" action="{{ route('torneos.fixture', $torneo->id) }}" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-success">Generar fixture</button>
        </form>
    @endif

    @if ($editable && $torneo->formato == 'eliminacion' && $torneo->estado == 'en_curso')
        <form method="POST" action="{{ route('torneos.avanzar', $torneo->id) }}" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-warning">Generar siguiente ronda</button>
        </form>
    @endif

    @foreach ($tablas as $titulo => $tabla)
        <h2 class="h5 mt-4">{{ $titulo }}</h2>
        <div class="table-responsive">
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        <th>#</th><th>Equipo</th><th>PJ</th><th>PG</th><th>PE</th>
                        <th>PP</th><th>GF</th><th>GC</th><th>DG</th><th>Pts</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tabla as $posicion => $fila)
                        <tr>
                            <td>{{ $posicion + 1 }}</td>
                            <td>{{ $fila['equipo'] }}</td>
                            <td>{{ $fila['pj'] }}</td>
                            <td>{{ $fila['pg'] }}</td>
                            <td>{{ $fila['pe'] }}</td>
                            <td>{{ $fila['pp'] }}</td>
                            <td>{{ $fila['gf'] }}</td>
                            <td>{{ $fila['gc'] }}</td>
                            <td>{{ $fila['dg'] }}</td>
                            <td><strong>{{ $fila['pts'] }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <h2 class="h5 mt-4">Calendario y resultados</h2>
    @include('partials.tabla-partidos', ['partidos' => $partidos, 'editable' => $editable])
@endsection
