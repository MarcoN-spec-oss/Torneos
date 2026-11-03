@extends('layouts.torneos')

@section('titulo', 'Mi Calendario')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Calendario de Partidos Programados</h1>
    <a href="{{ route('torneos.index') }}" class="btn btn-outline-secondary btn-sm">Volver a Torneos</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0 h6">Listado de Encuentros Programados</h5>
    </div>
    <div class="card-body">
        <div class="list-group list-group-flush">
            @if(isset($torneos) && $torneos->count() > 0)
                @foreach($torneos as $torneo)
                    @if($torneo->partidos && $torneo->partidos->count() > 0)
                        @foreach($torneo->partidos as $partido)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-secondary mb-1">{{ $torneo->nombre }} ({{ $torneo->deporte }})</span>
                                    <h6 class="mb-1">
                                        {{ optional($partido->equipoLocal)->nombre ?? 'Equipo Local' }} 
                                        <span class="text-muted">vs</span> 
                                        {{ optional($partido->equipoVisitante)->nombre ?? 'Equipo Visitante' }}
                                        <small class="text-muted">(Ronda {{ $partido->ronda }})</small>
                                    </h6>
                                    <small class="text-primary fw-bold">
                                        Fecha: {{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <span class="badge bg-{{ $partido->estado == 'JUGADO' ? 'success' : 'info' }}">
                                    {{ $partido->estado }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="text-muted py-2 border-bottom">
                            El torneo <strong>{{ $torneo->nombre }}</strong> aún no tiene partidos generados en su fixture.
                        </div>
                    @endif
                @endforeach
            @else
                <p class="text-muted mb-0">No hay torneos ni partidos registrados todavía.</p>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            list: 'Agenda'
        },
        events: [
            @if(isset($torneos))
                @foreach($torneos as $torneo)
                    @if($torneo->partidos)
                        @foreach($torneo->partidos as $partido)
                        {
                            title: '{{ addslashes($torneo->nombre) }} - R{{ $partido->ronda }}',
                            start: '{{ \Carbon\Carbon::parse($partido->fecha)->format("Y-m-d\TH:i:s") }}',
                            url: '{{ route("torneos.show", $torneo->id) }}',
                            color: '{{ $partido->estado == "JUGADO" ? "#198754" : "#0d6efd" }}'
                        },
                        @endforeach
                    @endif
                @endforeach
            @endif
        ]
    });
    calendar.render();
});
</script>
@endsection