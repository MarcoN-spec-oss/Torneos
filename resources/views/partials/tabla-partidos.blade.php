<div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
        <thead>
            <tr>
                <th>Fase</th>
                <th>Fecha</th>
                <th class="text-end">Local</th>
                <th class="text-center">Resultado</th>
                <th>Visitante</th>
                @if ($editable)
                    <th>Registrar o corregir resultado</th>
                    <th>Reprogramar</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($partidos as $partido)
                <tr>
                    <td>{{ $partido->fase }}</td>
                    <td>{{ $partido->fecha->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('equipos.show', $partido->local_id) }}">{{ $partido->local->nombre }}</a>
                    </td>
                    <td class="text-center">
                        @if (is_null($partido->goles_local))
                            vs
                        @else
                            <strong>{{ $partido->goles_local }} - {{ $partido->goles_visitante }}</strong>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('equipos.show', $partido->visitante_id) }}">{{ $partido->visitante->nombre }}</a>
                    </td>
                    @if ($editable)
                        <td>
                            <form method="POST" action="{{ route('partidos.update', $partido->id) }}" class="d-flex gap-1">
                                @csrf
                                @method('PUT')
                                <input type="number" name="goles_local" min="0" class="form-control form-control-sm" style="width:70px" value="{{ $partido->goles_local }}">
                                <input type="number" name="goles_visitante" min="0" class="form-control form-control-sm" style="width:70px" value="{{ $partido->goles_visitante }}">
                                <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('partidos.reprogramar', $partido->id) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <input type="datetime-local" name="fecha" class="form-control form-control-sm" value="{{ $partido->fecha->format('Y-m-d\TH:i') }}">
                                <button type="submit" class="btn btn-sm btn-outline-primary">Mover</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aún no hay partidos programados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
