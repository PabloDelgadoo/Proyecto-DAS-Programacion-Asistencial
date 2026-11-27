@extends('layouts.app')

@php
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
        4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
        7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre',
        10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBotonSecundario = 'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50';

    $dias = \App\Models\Agenda::DIAS;
    $hora = fn ($valor) => substr((string) $valor, 0, 5);
    $actividadesOfrecidas = $tiposActividad->flatMap->actividades->keyBy('id');
    $actividadesDelPeriodo = $agendas->pluck('actividad')->filter()->keyBy('id');
@endphp

@section('title', 'Agendas de profesionales')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Define la agenda de cada profesional: fechas del mes, actividad, horario y cupos.')

@section('actions')
    <a href="{{ route('programacion-anual.index') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-calendar3"></i> Programación anual
    </a>
    <a href="{{ route('agendas.exportar', array_filter(['anio' => $anio, 'mes' => $mes, 'usuario_id' => $usuarioId])) }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-download"></i> Exportar
    </a>
    <button type="button" data-modal-open="cargarAgendaDas"
            class="inline-flex items-center gap-2 rounded-lg border border-teal-200 bg-teal-50 px-4 py-2 text-[13px] font-semibold text-teal-700 transition-colors hover:bg-teal-100">
        <i class="bi bi-file-earmark-spreadsheet"></i> Cargar agenda DAS
    </button>
    <button type="button" data-modal-open="importarAgendas"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-upload"></i> Importar
    </button>
    <button type="button" data-modal-open="nuevaAgenda"
            class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
        <i class="bi bi-calendar-plus"></i> Nuevo bloque
    </button>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Filtros del período y del profesional --}}
    <form method="GET" action="{{ route('agendas.index') }}"
          class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-[150px]">
                <label class="{{ $claseLabel }}">Mes</label>
                <select name="mes" class="{{ $claseInput }}">
                    @foreach($meses as $numero => $nombreMes)
                        <option value="{{ $numero }}" @selected($mes === $numero)>{{ $nombreMes }}</option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-[110px]">
                <label class="{{ $claseLabel }}">Año</label>
                <input type="number" name="anio" value="{{ $anio }}" min="2020" max="2100"
                       class="{{ $claseInput }} font-mono-das">
            </div>

            <div class="min-w-[240px] flex-1">
                <label class="{{ $claseLabel }}">Profesional</label>
                <select name="usuario_id" class="{{ $claseInput }}">
                    <option value="">Todos los profesionales</option>
                    @foreach($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" @selected($usuarioId === $usuario->id)>
                            {{ $usuario->apellido }} {{ $usuario->nombre }}
                            @if($usuario->establecimientoAsignado) — {{ $usuario->establecimientoAsignado->nombre }}@endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>
                @if($hayFiltros)
                    <a href="{{ route('agendas.index', ['anio' => $anio, 'mes' => $mes]) }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                        <i class="bi bi-x-lg"></i> Limpiar
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Indicadores del período --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Profesionales con agenda</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ $totales['profesionales'] }}
            </span>
            <p class="mt-3 text-[12px] text-slate-500">de {{ $usuarios->count() }} profesionales activos</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Bloques del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ $totales['bloques'] }}
            </span>
            <p class="mt-3 text-[12px] text-slate-500">semanales o de una fecha puntual</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-teal-600">
                {{ number_format($totales['horas_mes'], 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">
                {{ number_format($totales['horas_semana'], 1, ',', '.') }} h por semana
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cupos del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ number_format($totales['cupos_mes'], 0, ',', '.') }}
            </span>
            <p class="mt-3 text-[12px] text-slate-500">cupos ofrecidos en {{ $meses[$mes] }}</p>
        </div>
    </div>

    {{-- Bloques de agenda del período, agrupados por profesional --}}
    @php
        $bloquesPorProfesional = $agendas
            ->filter(fn ($bloque) => $bloque->usuario !== null)
            ->groupBy('usuario_id');
    @endphp

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-calendar-week text-teal-500"></i>
                    Agenda de {{ $meses[$mes] }} {{ $anio }}
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    {{ $resumen->count() }} {{ $resumen->count() === 1 ? 'profesional' : 'profesionales' }}
                    · {{ $agendas->count() }} {{ $agendas->count() === 1 ? 'bloque' : 'bloques' }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3 text-left">Profesional</th>
                        <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse($resumen as $fila)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $fila->usuario?->apellido }} {{ $fila->usuario?->nombre }}
                                </p>
                                <p class="text-[12px] text-slate-500">
                                    {{ $fila->usuario?->profesion ?: 'Sin profesión registrada' }}
                                    · {{ $fila->bloques }} {{ $fila->bloques === 1 ? 'bloque' : 'bloques' }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    @if($fila->usuario)
                                        <button type="button" data-modal-open="verProfesional{{ $fila->usuario->id }}"
                                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                            <i class="bi bi-eye"></i> Ver
                                        </button>
                                        <button type="button" data-modal-open="editarProfesional{{ $fila->usuario->id }}"
                                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1.5 text-[12px] font-semibold text-teal-700 transition-colors hover:bg-teal-100">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-12 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                                        <i class="bi bi-calendar-x"></i>
                                    </span>
                                    <p class="mt-3 text-[15px] font-bold text-slate-600">Sin bloques de agenda</p>
                                    <p class="text-[13px] text-slate-500">Agrega el primer bloque para este período.</p>
                                    <button type="button" data-modal-open="nuevaAgenda"
                                            class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white transition-colors hover:bg-teal-700">
                                        <i class="bi bi-calendar-plus"></i> Nuevo bloque
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Carga semanal por profesional frente a sus horas de contrato --}}
    @if($resumen->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-person-lines-fill text-teal-500"></i>
                    Carga por profesional
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Horas semanales de agenda comparadas con las horas de contrato registradas.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-3 text-left">Profesional</th>
                            <th class="whitespace-nowrap px-6 py-3 text-center">Bloques</th>
                            <th class="whitespace-nowrap px-6 py-3 text-right">Horas por semana</th>
                            <th class="whitespace-nowrap px-6 py-3 text-right">Contrato</th>
                            <th class="whitespace-nowrap px-6 py-3 text-right">Horas del mes</th>
                            <th class="whitespace-nowrap px-6 py-3 text-center">Cupos del mes</th>
                            <th class="whitespace-nowrap px-6 py-3 text-center">Estado</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                        @foreach($resumen as $fila)
                            @php
                                $contrato = $fila->contrato;
                                if ($contrato === null) {
                                    [$estadoTexto, $estadoClase] = ['Sin contrato', 'border-slate-200 bg-slate-50 text-slate-500'];
                                } elseif ($fila->horas_semana > $contrato + 0.01) {
                                    [$estadoTexto, $estadoClase] = ['Sobrecarga', 'border-rose-200 bg-rose-50 text-rose-700'];
                                } elseif ($fila->horas_semana < $contrato - 0.01) {
                                    [$estadoTexto, $estadoClase] = ['Holgura', 'border-amber-200 bg-amber-50 text-amber-700'];
                                } else {
                                    [$estadoTexto, $estadoClase] = ['Ajustada', 'border-emerald-200 bg-emerald-50 text-emerald-700'];
                                }
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $fila->usuario?->apellido }} {{ $fila->usuario?->nombre }}
                                    </p>
                                    <p class="text-[12px] text-slate-500">
                                        {{ $fila->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                                    </p>
                                </td>
                                <td class="font-mono-das px-6 py-4 text-center">{{ $fila->bloques }}</td>
                                <td class="font-mono-das whitespace-nowrap px-6 py-4 text-right font-semibold text-slate-700">
                                    {{ number_format($fila->horas_semana, 1, ',', '.') }} h
                                </td>
                                <td class="font-mono-das whitespace-nowrap px-6 py-4 text-right text-slate-500">
                                    {{ $contrato !== null ? number_format($contrato, 0, ',', '.') . ' h' : '—' }}
                                </td>
                                <td class="font-mono-das whitespace-nowrap px-6 py-4 text-right">
                                    {{ number_format($fila->horas_mes, 1, ',', '.') }} h
                                </td>
                                <td class="font-mono-das px-6 py-4 text-center">{{ $fila->cupos_mes }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-[10.5px] font-extrabold uppercase {{ $estadoClase }}">
                                        {{ $estadoTexto }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

{{-- Modales: ver en detalle y editar todos los días del profesional en el período --}}
@foreach($bloquesPorProfesional as $profesionalId => $bloquesPerfil)
    @php
        $usuarioPerfil = $bloquesPerfil->first()->usuario;
        $formularioPerfil = 'agenda_profesional_' . $profesionalId;
        $conErrorPerfil = $errors->any() && old('formulario') === $formularioPerfil;
        $filasPerfil = $conErrorPerfil
            ? (array) old('bloques', [])
            : $bloquesPerfil->map(fn ($bloque) => [
                'id' => $bloque->id,
                'fecha' => $bloque->fecha?->format('Y-m-d'),
                'dia_semana' => $bloque->dia_semana,
                'actividad_id' => $bloque->actividad_id,
                'hora_inicio' => $hora($bloque->hora_inicio),
                'hora_fin' => $hora($bloque->hora_fin),
                'cupos' => $bloque->cupos,
            ])->values()->all();

        if ($filasPerfil === []) {
            $filasPerfil = [[
                'id' => null,
                'fecha' => null,
                'dia_semana' => 1,
                'actividad_id' => $actividadesOfrecidas->keys()->first(),
                'hora_inicio' => '08:00',
                'hora_fin' => '12:00',
                'cupos' => 1,
            ]];
        }

        $siguienteIndice = 0;
        foreach (array_keys($filasPerfil) as $claveFila) {
            $siguienteIndice = max($siguienteIndice, (int) $claveFila + 1);
        }
    @endphp

    @php
        $horasPerfil = $bloquesPerfil->sum(fn ($bloque) => $bloque->horasDelMes());
        $cantidadPerfil = $bloquesPerfil->count();
    @endphp

    <div id="verProfesional{{ $profesionalId }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-3xl overflow-y-auto overflow-x-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-start justify-between gap-3 rounded-t-2xl bg-slate-800 px-6 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-calendar-week"></i> Agenda de {{ $usuarioPerfil->nombre }} {{ $usuarioPerfil->apellido }}
                    </h2>
                    <p class="mt-0.5 text-[12.5px] text-slate-300">
                        {{ $meses[$mes] }} {{ $anio }} · {{ $cantidadPerfil }} {{ $cantidadPerfil === 1 ? 'bloque' : 'bloques' }}
                        · {{ number_format($horasPerfil, 2, ',', '.') }} h del mes
                    </p>
                </div>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11.5px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="whitespace-nowrap px-6 py-3 text-left">Día</th>
                            <th class="whitespace-nowrap px-6 py-3 text-left">Horario</th>
                            <th class="px-6 py-3 text-left">Actividad</th>
                            <th class="whitespace-nowrap px-6 py-3 text-center">Cupos</th>
                            <th class="whitespace-nowrap px-6 py-3 text-right">Horas del mes</th>
                            <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                        @foreach($bloquesPerfil as $bloque)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-3">
                                    <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                                        {{ $bloque->etiquetaDia() }}
                                    </span>
                                    @if($bloque->esFechaUnica())
                                        <p class="mt-1 text-[10.5px] font-bold uppercase tracking-wider text-teal-600">Fecha única</p>
                                    @endif
                                </td>
                                <td class="font-mono-das whitespace-nowrap px-6 py-3 font-semibold text-slate-700">
                                    {{ $hora($bloque->hora_inicio) }} – {{ $hora($bloque->hora_fin) }}
                                </td>
                                <td class="px-6 py-3">
                                    <p class="font-semibold text-slate-800">{{ $bloque->actividad?->nombre ?? 'Sin actividad' }}</p>
                                    @if($bloque->actividad?->tipoActividad)
                                        <p class="text-[12px] text-slate-500">{{ $bloque->actividad->tipoActividad->nombre }}</p>
                                    @endif
                                    @if($bloque->observacion)
                                        <p class="mt-0.5 text-[12px] text-slate-500"><i class="bi bi-info-circle"></i> {{ $bloque->observacion }}</p>
                                    @endif
                                </td>
                                <td class="font-mono-das px-6 py-3 text-center font-semibold text-slate-700">
                                    {{ $bloque->cupos }}
                                </td>
                                <td class="font-mono-das whitespace-nowrap px-6 py-3 text-right">
                                    {{ number_format($bloque->horasDelMes(), 2, ',', '.') }} h
                                </td>
                                <td class="px-6 py-3">
                                    <form action="{{ route('agendas.destroy', $bloque) }}" method="POST"
                                          class="flex justify-center"
                                          onsubmit="return confirm('¿Eliminar este bloque de agenda?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[12px] font-semibold text-rose-700 transition-colors hover:bg-rose-100"
                                                aria-label="Eliminar bloque">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cerrar</button>
                <button type="button" data-modal-close data-modal-open="editarProfesional{{ $profesionalId }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-pencil-square"></i> Editar agenda
                </button>
            </div>
        </div>
    </div>

    <div id="editarProfesional{{ $profesionalId }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto overflow-x-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('agendas.profesional.update', $profesionalId) }}" method="POST"
                  data-editor-agenda data-siguiente-indice="{{ $siguienteIndice }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="formulario" value="{{ $formularioPerfil }}">
                <input type="hidden" name="anio" value="{{ $anio }}">
                <input type="hidden" name="mes" value="{{ $mes }}">

                <div class="flex items-start justify-between gap-3 rounded-t-2xl bg-slate-800 px-6 py-4">
                    <div>
                        <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                            <i class="bi bi-person-lines-fill"></i>
                            Editar agenda de {{ $usuarioPerfil?->nombre }} {{ $usuarioPerfil?->apellido }}
                        </h2>
                        <p class="mt-0.5 text-[12.5px] text-slate-300">
                            {{ $meses[$mes] }} {{ $anio }} ·
                            {{ $usuarioPerfil?->profesion ?: 'Sin profesión registrada' }} ·
                            {{ count($filasPerfil) }} {{ count($filasPerfil) === 1 ? 'bloque' : 'bloques' }}
                        </p>
                    </div>
                    <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="px-6 py-5">
                    @if($conErrorPerfil)
                        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <p class="mb-3 text-[12px] text-slate-500">
                        El profesional y el período no cambian. Cada día puede tener su propio horario, actividad y cupos.
                    </p>

                    <div class="space-y-3" data-bloques-agenda>
                        @foreach($filasPerfil as $indiceFila => $fila)
                            @php $idActividadFila = (int) ($fila['actividad_id'] ?? 0); @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4" data-bloque-agenda>
                                <input type="hidden" name="bloques[{{ $indiceFila }}][id]" value="{{ $fila['id'] ?? '' }}">
                                <input type="hidden" name="bloques[{{ $indiceFila }}][fecha]" value="{{ $fila['fecha'] ?? '' }}">

                                <div class="grid gap-3 sm:grid-cols-3">
                                    <div>
                                        @if(!empty($fila['fecha']))
                                            <p class="{{ $claseLabel }}">Día</p>
                                            <p class="flex h-[38px] items-center rounded-lg border border-slate-200 bg-white px-3 text-[13px] font-semibold text-slate-700">
                                                {{ $dias[(int) ($fila['dia_semana'] ?? 1)] ?? '' }}
                                                {{ \Illuminate\Support\Carbon::parse($fila['fecha'])->day }}
                                            </p>
                                            <input type="hidden" name="bloques[{{ $indiceFila }}][dia_semana]"
                                                   value="{{ (int) ($fila['dia_semana'] ?? 1) }}">
                                        @else
                                            <label for="diaP{{ $profesionalId }}_{{ $indiceFila }}" class="{{ $claseLabel }}">Día</label>
                                            <select name="bloques[{{ $indiceFila }}][dia_semana]" id="diaP{{ $profesionalId }}_{{ $indiceFila }}"
                                                    class="{{ $claseInput }}" required>
                                                @foreach($dias as $numeroDia => $nombreDia)
                                                    <option value="{{ $numeroDia }}" @selected((int) ($fila['dia_semana'] ?? 0) === $numeroDia)>
                                                        {{ $nombreDia }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="actividadP{{ $profesionalId }}_{{ $indiceFila }}" class="{{ $claseLabel }}">Actividad</label>
                                        <select name="bloques[{{ $indiceFila }}][actividad_id]" id="actividadP{{ $profesionalId }}_{{ $indiceFila }}"
                                                class="{{ $claseInput }}" required>
                                            @if($idActividadFila > 0 && !$actividadesOfrecidas->has($idActividadFila) && $actividadesDelPeriodo->has($idActividadFila))
                                                <option value="{{ $idActividadFila }}" selected>
                                                    {{ $actividadesDelPeriodo[$idActividadFila]->nombre }} (actual)
                                                </option>
                                            @endif
                                            @foreach($tiposActividad as $tipo)
                                                @if($tipo->actividades->isNotEmpty())
                                                    <optgroup label="{{ $tipo->nombre }}">
                                                        @foreach($tipo->actividades as $actividad)
                                                            <option value="{{ $actividad->id }}" @selected($idActividadFila === $actividad->id)>
                                                                {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="inicioP{{ $profesionalId }}_{{ $indiceFila }}" class="{{ $claseLabel }}">Hora de inicio</label>
                                        <input type="time" name="bloques[{{ $indiceFila }}][hora_inicio]" id="inicioP{{ $profesionalId }}_{{ $indiceFila }}"
                                               class="{{ $claseInput }} font-mono-das"
                                               value="{{ $fila['hora_inicio'] ?? '08:00' }}" required>
                                    </div>

                                    <div>
                                        <label for="finP{{ $profesionalId }}_{{ $indiceFila }}" class="{{ $claseLabel }}">Hora de término</label>
                                        <input type="time" name="bloques[{{ $indiceFila }}][hora_fin]" id="finP{{ $profesionalId }}_{{ $indiceFila }}"
                                               class="{{ $claseInput }} font-mono-das"
                                               value="{{ $fila['hora_fin'] ?? '12:00' }}" required>
                                    </div>

                                    <div>
                                        <label for="cuposP{{ $profesionalId }}_{{ $indiceFila }}" class="{{ $claseLabel }}">Cupos</label>
                                        <input type="number" name="bloques[{{ $indiceFila }}][cupos]" id="cuposP{{ $profesionalId }}_{{ $indiceFila }}"
                                               class="{{ $claseInput }} font-mono-das"
                                               min="1" max="999" value="{{ $fila['cupos'] ?? 1 }}" required>
                                    </div>
                                </div>

                                <div class="mt-3 flex justify-end">
                                    <button type="button" data-quitar-bloque
                                            class="inline-flex items-center gap-1 text-[12px] font-semibold text-slate-500 transition-colors hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-40">
                                        <i class="bi bi-x-lg"></i> Quitar día
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>

                    <div class="flex items-center gap-2">
                        <button type="button" data-agregar-bloque class="{{ $claseBotonSecundario }}">
                            <i class="bi bi-plus-lg"></i> Agregar día
                        </button>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                            <i class="bi bi-check-lg"></i> Guardar cambios
                        </button>
                    </div>
                </div>
            <template data-plantilla-bloque>
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4" data-bloque-agenda>
                    <input type="hidden" name="bloques[__INDICE__][id]" value="">
                    <input type="hidden" name="bloques[__INDICE__][fecha]" value="">

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label for="diaP{{ $profesionalId }}___INDICE__" class="{{ $claseLabel }}">Día</label>
                            <select name="bloques[__INDICE__][dia_semana]" id="diaP{{ $profesionalId }}___INDICE__"
                                    class="{{ $claseInput }}" required>
                                @foreach($dias as $numeroDia => $nombreDia)
                                    <option value="{{ $numeroDia }}">{{ $nombreDia }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="actividadP{{ $profesionalId }}___INDICE__" class="{{ $claseLabel }}">Actividad</label>
                            <select name="bloques[__INDICE__][actividad_id]" id="actividadP{{ $profesionalId }}___INDICE__"
                                    class="{{ $claseInput }}" required>
                                @foreach($tiposActividad as $tipo)
                                    @if($tipo->actividades->isNotEmpty())
                                        <optgroup label="{{ $tipo->nombre }}">
                                            @foreach($tipo->actividades as $actividad)
                                                <option value="{{ $actividad->id }}">
                                                    {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="inicioP{{ $profesionalId }}___INDICE__" class="{{ $claseLabel }}">Hora de inicio</label>
                            <input type="time" name="bloques[__INDICE__][hora_inicio]" id="inicioP{{ $profesionalId }}___INDICE__"
                                   class="{{ $claseInput }} font-mono-das" value="08:00" required>
                        </div>

                        <div>
                            <label for="finP{{ $profesionalId }}___INDICE__" class="{{ $claseLabel }}">Hora de término</label>
                            <input type="time" name="bloques[__INDICE__][hora_fin]" id="finP{{ $profesionalId }}___INDICE__"
                                   class="{{ $claseInput }} font-mono-das" value="12:00" required>
                        </div>

                        <div>
                            <label for="cuposP{{ $profesionalId }}___INDICE__" class="{{ $claseLabel }}">Cupos</label>
                            <input type="number" name="bloques[__INDICE__][cupos]" id="cuposP{{ $profesionalId }}___INDICE__"
                                   class="{{ $claseInput }} font-mono-das" min="1" max="999" value="1" required>
                        </div>
                    </div>

                    <div class="mt-3 flex justify-end">
                        <button type="button" data-quitar-bloque
                                class="inline-flex items-center gap-1 text-[12px] font-semibold text-slate-500 transition-colors hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-40">
                            <i class="bi bi-x-lg"></i> Quitar día
                        </button>
                    </div>
                </div>
            </template>
            </form>
        </div>
    </div>
@endforeach

{{-- Modal: crear bloques nuevos (asistente en dos pasos) --}}
@php
    $conErrorNuevo = $errors->any() && old('formulario') === 'agenda_nueva';
    $valorNuevo = fn ($campo, $actual) => $conErrorNuevo ? old($campo) : $actual;
    $fechasElegidas = $conErrorNuevo ? array_values((array) old('fechas', [])) : [];
    $horarioElegido = $conErrorNuevo ? (array) old('horario', []) : [];
    $actividadNueva = $conErrorNuevo ? old('actividad_id') : null;
    $usuarioNuevo = $valorNuevo('usuario_id', null);
    $mesNuevo = (int) $valorNuevo('mes', $mes);
    $anioNuevo = (int) $valorNuevo('anio', $anio);
    $horarioPrevio = $horarioElegido !== [] ? reset($horarioElegido) : [];
    $horarioBase = array_merge(
        ['hora_inicio' => '08:00', 'hora_fin' => '12:00', 'cupos' => 1],
        array_filter(is_array($horarioPrevio) ? $horarioPrevio : [], fn ($valor) => filled($valor))
    );

    // Si el envío volvió con errores, se reconstruyen las actividades agregadas.
    $gruposPrevios = [];

    if ($conErrorNuevo) {
        $idsActividad = array_values(array_filter(array_map(
            fn ($fecha) => (int) (($horarioElegido[$fecha]['actividad_id'] ?? $actividadNueva) ?? 0),
            $fechasElegidas
        )));
        $nombresActividad = $idsActividad !== []
            ? \App\Models\Actividad::whereIn('id', $idsActividad)->pluck('nombre', 'id')
            : collect();

        foreach ($fechasElegidas as $fecha) {
            $horarioFecha = (array) ($horarioElegido[$fecha] ?? []);
            $actividadGrupo = (int) ($horarioFecha['actividad_id'] ?? $actividadNueva ?? 0);
            $clave = implode('|', [
                $actividadGrupo,
                $horarioFecha['hora_inicio'] ?? '',
                $horarioFecha['hora_fin'] ?? '',
                $horarioFecha['cupos'] ?? '',
            ]);

            if (! isset($gruposPrevios[$clave])) {
                $gruposPrevios[$clave] = [
                    'actividad_id' => $actividadGrupo,
                    'actividad' => (string) ($nombresActividad[$actividadGrupo] ?? 'Actividad'),
                    'hora_inicio' => substr((string) ($horarioFecha['hora_inicio'] ?? '08:00'), 0, 5),
                    'hora_fin' => substr((string) ($horarioFecha['hora_fin'] ?? '12:00'), 0, 5),
                    'cupos' => (int) ($horarioFecha['cupos'] ?? 1),
                    'fechas' => [],
                ];
            }

            $gruposPrevios[$clave]['fechas'][] = (string) $fecha;
        }

        $gruposPrevios = array_values($gruposPrevios);
        // Las fechas del envío quedan dentro de las actividades agregadas.
        $fechasElegidas = [];
    }
@endphp

<div id="nuevaAgenda" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('agendas.store') }}" method="POST" id="formNuevaAgenda" class="flex min-h-0 flex-col">
            @csrf
            <input type="hidden" name="formulario" value="agenda_nueva">

            <div class="flex items-start justify-between gap-3 rounded-t-2xl bg-slate-800 px-6 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-calendar-plus"></i> Nuevo bloque de agenda
                    </h2>
                    <p class="mt-0.5 text-[12.5px] text-slate-300" data-paso-texto>
                        Paso 1 de 2 · Elige el profesional
                    </p>
                </div>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="min-h-0 flex-1 overflow-y-auto px-6 py-5">
                @if($conErrorNuevo)
                    <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Paso 1: profesional y actividad --}}
                <div data-paso="1" class="space-y-4">
                    <div>
                        <label for="usuarioNuevo" class="{{ $claseLabel }}">Profesional</label>
                        <select name="usuario_id" id="usuarioNuevo" class="{{ $claseInput }}" required>
                            <option value="" disabled @selected(!$usuarioNuevo)>Selecciona un profesional</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" @selected($usuarioNuevo == $usuario->id)>
                                    {{ $usuario->apellido }} {{ $usuario->nombre }}
                                    @if($usuario->establecimientoAsignado) — {{ $usuario->establecimientoAsignado->nombre }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <p class="text-[12px] text-slate-500">
                        Después podrás elegir la actividad, los días del mes y el horario de cada fecha.
                    </p>

                    <p data-agenda-existente class="hidden rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[12.5px] text-amber-700">
                        <i class="bi bi-info-circle mr-1"></i><span data-agenda-existente-texto></span>
                    </p>
                </div>

                {{-- Paso 2: actividad, calendario del mes y fechas --}}
                <div data-paso="2" class="hidden space-y-5">
                    {{-- Actividades agregadas con Seguir; se guardan todas al final. --}}
                    <div data-grupos-seccion class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 bg-slate-50 px-4 py-2.5">
                            <p class="text-[12px] font-bold text-slate-700">Actividades agregadas</p>
                            <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-bold text-slate-500"
                                  data-grupos-contador>0</span>
                        </div>
                        <ul class="divide-y divide-slate-100" data-grupos-lista></ul>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Profesional</p>
                        <p class="mt-1 text-[13px] font-semibold text-slate-800" data-resumen-agenda>—</p>
                        <button type="button" data-volver-paso class="mt-1 text-[12px] font-semibold text-teal-700 hover:underline">
                            Cambiar
                        </button>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="mesNuevo" class="{{ $claseLabel }}">Mes</label>
                            <select name="mes" id="mesNuevo" class="{{ $claseInput }}" required>
                                @foreach($meses as $numero => $nombreMes)
                                    <option value="{{ $numero }}" @selected($mesNuevo === $numero)>{{ $nombreMes }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="anioNuevo" class="{{ $claseLabel }}">Año</label>
                            <input type="number" name="anio" id="anioNuevo" class="{{ $claseInput }} font-mono-das"
                                   min="2020" max="2100" value="{{ $anioNuevo }}" required>
                        </div>
                    </div>

                    <div>
                        <label for="actividadNueva" class="{{ $claseLabel }}">Actividad</label>
                        <select name="actividad_id" id="actividadNueva" class="{{ $claseInput }}">
                            <option value="" disabled @selected(!$actividadNueva)>Selecciona una actividad</option>
                            @foreach($tiposActividad as $tipo)
                                @if($tipo->actividades->isNotEmpty())
                                    <optgroup label="{{ $tipo->nombre }}">
                                        @foreach($tipo->actividades as $actividad)
                                            <option value="{{ $actividad->id }}" @selected($actividadNueva == $actividad->id)>
                                                {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-[12px] text-slate-500">
                            Elige la actividad, marca los días en el calendario y define el horario que comparten.
                            Usa <span class="font-semibold">Seguir</span> para agregar otra actividad sin guardar.
                        </p>
                    </div>

                    <div>
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="{{ $claseLabel }} mb-0">
                                Calendario de <span data-calendario-titulo>{{ $meses[$mesNuevo] }} {{ $anioNuevo }}</span>
                            </p>
                            <span class="rounded-md border border-teal-200 bg-teal-50 px-2 py-0.5 text-[11px] font-bold text-teal-700"
                                  data-calendario-contador>0 fechas</span>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <div class="grid grid-cols-7 gap-1 text-center text-[10.5px] font-extrabold uppercase tracking-wider text-slate-400">
                                @foreach(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $abreviatura)
                                    <span class="py-1">{{ $abreviatura }}</span>
                                @endforeach
                            </div>
                            <div class="mt-1 grid grid-cols-7 gap-1" data-calendario-dias></div>
                        </div>

                        <p class="mt-2 text-[12px] text-slate-500" data-ayuda-calendario>
                            Pulsa un día para agregarlo. Vuelve a pulsarlo para quitarlo.
                        </p>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <p class="{{ $claseLabel }} mb-0">Días marcados</p>
                            <span class="text-[11.5px] text-slate-400" data-sin-fechas>Sin fechas todavía</span>
                        </div>

                        <p class="mb-2 text-[12px] text-slate-500">
                            Un solo horario para todos los días marcados (08:00–12:00 y 1 cupo al empezar).
                        </p>

                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2">
                            <div class="flex flex-wrap items-center gap-1.5" data-dias-seleccionados></div>

                            <div class="mt-2 grid gap-2 sm:grid-cols-3" data-horario-comun>
                                <div>
                                    <label class="mb-1 block text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Inicio</label>
                                    <input type="time" data-campo="hora_inicio" value="{{ $horarioBase['hora_inicio'] }}"
                                           class="{{ $claseInput }} font-mono-das" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Término</label>
                                    <input type="time" data-campo="hora_fin" value="{{ $horarioBase['hora_fin'] }}"
                                           class="{{ $claseInput }} font-mono-das" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Cupos</label>
                                    <input type="number" data-campo="cupos" value="{{ $horarioBase['cupos'] }}" min="1" max="999"
                                           class="{{ $claseInput }} font-mono-das" required>
                                </div>
                            </div>
                        </div>

                        {{-- Horarios por fecha que se envían al servidor (uno por día marcado). --}}
                        <div data-horarios-ocultos></div>
                    </div>

                    <p class="text-[12px] text-slate-500">
                        Usa <span class="font-semibold">Seguir</span> para agregar más actividades o días sin guardar,
                        y <span class="font-semibold">Guardar</span> al terminar. Cada fecha marcada genera su propio bloque.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cerrar</button>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-volver-paso class="{{ $claseBotonSecundario }} hidden">
                        <i class="bi bi-arrow-left"></i> Atrás
                    </button>

                    <button type="button" data-continuar-paso
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                        Continuar <i class="bi bi-arrow-right"></i>
                    </button>

                    <div data-botones-guardar class="flex items-center gap-2">
                        <button type="button" data-seguir-agregar
                                class="{{ $claseBotonSecundario }} gap-1.5">
                            <i class="bi bi-plus-lg"></i> Seguir
                        </button>

                        <button type="submit" data-guardar-agenda disabled
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700 disabled:cursor-not-allowed disabled:opacity-40">
                            <i class="bi bi-check-lg"></i> Guardar
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: cargar la planilla de agenda semanal que entrega la DAS --}}
<div id="cargarAgendaDas" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('agendas.importar-das') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="formulario" value="agenda_das">

            <div class="flex items-center justify-between rounded-t-2xl bg-slate-800 px-6 py-4">
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Cargar agenda DAS
                </h2>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="space-y-4 px-6 py-5">
                @if(old('formulario') === 'agenda_das' && session('error'))
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">{{ session('error') }}</div>
                @endif
                @if(old('formulario') === 'agenda_das' && $errors->any())
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach($errors->all() as $errorDas)
                                <li>{{ $errorDas }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="usuarioDas" class="{{ $claseLabel }}">Profesional</label>
                    <select name="usuario_id" id="usuarioDas" class="{{ $claseInput }}" required>
                        <option value="" disabled @selected(!old('usuario_id', $usuarioId))>Selecciona un profesional</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}" @selected((int) old('usuario_id', $usuarioId) === $usuario->id)>
                                {{ $usuario->apellido }} {{ $usuario->nombre }}
                                @if($usuario->establecimientoAsignado) — {{ $usuario->establecimientoAsignado->nombre }}@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="mesDas" class="{{ $claseLabel }}">Mes</label>
                        <select name="mes" id="mesDas" class="{{ $claseInput }}" required>
                            @foreach($meses as $numero => $nombreMes)
                                <option value="{{ $numero }}" @selected((int) old('mes', $mes) === $numero)>{{ $nombreMes }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="anioDas" class="{{ $claseLabel }}">Año</label>
                        <input type="number" name="anio" id="anioDas" min="2020" max="2100" value="{{ old('anio', $anio) }}" required class="{{ $claseInput }}">
                    </div>
                </div>

                <div>
                    <label class="{{ $claseLabel }}">Planilla de la agenda</label>
                    <input type="file" name="archivo" accept=".xlsx,.xls,.ods" required
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
                    <p class="mt-1 text-[11.5px] text-slate-400">Archivo Excel de hasta 4 MB, tal como lo entrega la DAS.</p>
                </div>

                <label class="flex items-start gap-2 text-[13px] text-slate-700">
                    <input type="checkbox" name="reemplazar" value="1" @checked(old('reemplazar')) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-teal-600">
                    <span>
                        <span class="font-semibold">Reemplazar la agenda del mes</span>
                        <span class="block text-[12px] text-slate-500">Quita los bloques que el profesional ya tiene en ese mes antes de cargar la planilla.</span>
                    </span>
                </label>

                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-[12px] text-slate-600">
                    <p class="font-bold text-slate-700">Cómo se lee la planilla</p>
                    <ul class="mt-1 list-disc space-y-1 pl-4">
                        <li>Una fila con los días (Lunes, Martes, ...). Bajo cada día va la actividad de cada cupo y, a su izquierda, la hora en que empieza.</li>
                        <li>Los cupos seguidos de la misma actividad forman un bloque. Por ejemplo, Morbilidad a las 08:00, 08:20 y 08:40 queda como un bloque de 08:00 a 09:00 con 3 cupos.</li>
                        <li>Una fila en blanco separa la mañana de la tarde. El último bloque termina a las 13:00 o a las 17:00.</li>
                        <li>Las actividades que no están en el catálogo se agregan solas. Una nota escrita a la derecha del cupo queda como observación del bloque.</li>
                        <li>Los bloques se repiten todas las semanas del mes elegido.</li>
                    </ul>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-upload"></i> Cargar agenda
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: importar bloques desde CSV o XLSX --}}
<div id="importarAgendas" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('agendas.importar') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="flex items-center justify-between rounded-t-2xl bg-slate-800 px-6 py-4">
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                    <i class="bi bi-upload"></i> Importar agendas
                </h2>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="space-y-4 px-6 py-5">
                @if(session('import_errores'))
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                        <p class="font-semibold">
                            {{ session('import_total', count(session('import_errores'))) }}
                            {{ (int) session('import_total', count(session('import_errores'))) === 1 ? 'fila con errores' : 'filas con errores' }}.
                        </p>
                        <ul class="mt-1 max-h-40 list-disc space-y-1 overflow-y-auto pl-4 font-mono text-[11.5px]">
                            @foreach(session('import_errores') as $errorImportacion)
                                <li>{{ $errorImportacion }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="{{ $claseLabel }}">Archivo</label>
                    <input type="file" name="archivo" accept=".csv,.txt,.xlsx" required
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
                    <p class="mt-1 text-[11.5px] text-slate-400">
                        Hasta 4 MB y 2000 filas. Los bloques que ya existen se omiten sin duplicarse.
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-[12px] text-slate-600">
                    <p class="font-bold text-slate-700">Columnas del archivo</p>
                    <p class="mt-1">
                        Obligatorias: <span class="font-mono">rut</span>, <span class="font-mono">actividad</span>,
                        <span class="font-mono">dia_semana</span>, <span class="font-mono">hora_inicio</span>,
                        <span class="font-mono">hora_fin</span>, <span class="font-mono">mes</span>,
                        <span class="font-mono">anio</span>.
                    </p>
                    <p class="mt-1">
                        Opcionales: <span class="font-mono">profesional</span>, <span class="font-mono">tipo_actividad</span>
                        (útil si el nombre de la actividad se repite), <span class="font-mono">cupos</span>
                        y <span class="font-mono">fecha</span> (AAAA-MM-DD) para un bloque de una fecha puntual.
                    </p>
                    <p class="mt-2 text-[11.5px] text-slate-500">
                        Día y mes aceptan nombre o número (ej. <span class="font-mono">Jueves</span> o
                        <span class="font-mono">4</span>). Descarga la plantilla o exporta la agenda actual para usarla como base.
                    </p>
                    <a href="{{ route('agendas.plantilla') }}"
                       class="mt-2 inline-flex items-center gap-1.5 text-[12px] font-semibold text-teal-700 hover:underline">
                        <i class="bi bi-filetype-csv"></i> Descargar plantilla CSV
                    </a>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-upload"></i> Importar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var formulario = @json(old('formulario'));
        var huboErrorNuevo = @json($conErrorNuevo);

        // Asistente de creación: paso 1 (profesional) y paso 2 (actividad y fechas).
        var modal = document.getElementById('nuevaAgenda');
        var irPaso = function () {};

        if (modal) {
            var pasos = modal.querySelectorAll('[data-paso]');
            var textoPaso = modal.querySelector('[data-paso-texto]');
            var botonContinuar = modal.querySelector('[data-continuar-paso]');
            var botonesGuardar = modal.querySelector('[data-botones-guardar]');
            var botonesEnvio = modal.querySelectorAll('[data-guardar-agenda]');
            var botonesVolver = modal.querySelectorAll('[data-volver-paso]');
            var botonSeguir = modal.querySelector('[data-seguir-agregar]');
            var gruposSeccion = modal.querySelector('[data-grupos-seccion]');
            var gruposLista = modal.querySelector('[data-grupos-lista]');
            var gruposContador = modal.querySelector('[data-grupos-contador]');
            var resumen = modal.querySelector('[data-resumen-agenda]');
            var ayudaCalendario = modal.querySelector('[data-ayuda-calendario]');
            var usuario = document.getElementById('usuarioNuevo');
            var selectActividad = document.getElementById('actividadNueva');
            var selectMes = document.getElementById('mesNuevo');
            var inputAnio = document.getElementById('anioNuevo');
            var calendario = modal.querySelector('[data-calendario-dias]');
            var tituloCalendario = modal.querySelector('[data-calendario-titulo]');
            var contadorFechas = modal.querySelector('[data-calendario-contador]');
            var sinFechas = modal.querySelector('[data-sin-fechas]');
            var diasSeleccionados = modal.querySelector('[data-dias-seleccionados]');
            var contenedorHorarios = modal.querySelector('[data-horarios-ocultos]');
            var camposHorario = modal.querySelectorAll('[data-horario-comun] [data-campo]');
            var nombresLargos = @json($dias);
            var nombresMeses = @json($meses);
            // Bloques ya cargados por profesional, con clave "usuario-anio-mes".
            var conteosAgenda = @json($conteosAgenda);
            // Actividades agregadas con Seguir: se guardan juntas al final.
            var grupos = @json($gruposPrevios);
            var fechasEnGrupos = new Set();
            // Fechas marcadas por el usuario, con formato AAAA-MM-DD.
            var fechasMarcadas = new Set();

            grupos.forEach(function (grupo) {
                grupo.fechas.forEach(function (fecha) { fechasEnGrupos.add(fecha); });
            });

            // Los botones usan inline-flex, que gana a .hidden en el CSS: se controla el display.
            var mostrarBoton = function (boton, visible) {
                boton.classList.toggle('hidden', !visible);
                boton.style.display = visible ? '' : 'none';
            };

            var etiquetaFecha = function (fecha) {
                var partes = fecha.split('-').map(Number);
                var fechaJs = new Date(partes[0], partes[1] - 1, partes[2]);
                var diaSemana = fechaJs.getDay() === 0 ? 7 : fechaJs.getDay();

                return (nombresLargos[String(diaSemana)] || '') + ' ' + partes[2];
            };

            // Un día ya agregado con Seguir no se puede volver a marcar.
            var claseDia = function (fecha) {
                if (fechasEnGrupos.has(fecha)) {
                    return 'flex h-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-[12.5px] font-semibold text-slate-400';
                }

                return 'flex h-9 items-center justify-center rounded-lg border text-[12.5px] font-semibold transition-colors '
                    + (fechasMarcadas.has(fecha)
                        ? 'border-teal-600 bg-teal-600 text-white'
                        : 'border-slate-200 bg-white text-slate-600 hover:border-teal-400 hover:text-teal-700');
            };

            var pintarDia = function (fecha) {
                var boton = calendario.querySelector('[data-dia-calendario="' + fecha + '"]');

                if (boton) boton.className = claseDia(fecha);
            };

            // Un solo horario para todos los días: los días se ven como chips.
            var valorHorario = function (campo) {
                return modal.querySelector('[data-horario-comun] [data-campo="' + campo + '"]').value;
            };

            var renderDias = function () {
                diasSeleccionados.innerHTML = '';

                Array.from(fechasMarcadas).sort().forEach(function (fecha) {
                    var chip = document.createElement('span');
                    chip.className = 'inline-flex items-center gap-1 rounded-md border border-teal-200 bg-teal-50 px-2 py-1 text-[11px] font-semibold text-teal-700';
                    chip.textContent = etiquetaFecha(fecha);

                    var quitar = document.createElement('button');
                    quitar.type = 'button';
                    quitar.setAttribute('data-quitar-fecha', fecha);
                    quitar.setAttribute('aria-label', 'Quitar ' + etiquetaFecha(fecha));
                    quitar.className = 'text-teal-600 transition-colors hover:text-rose-600';
                    quitar.innerHTML = '<i class="bi bi-x-lg"></i>';

                    chip.appendChild(quitar);
                    diasSeleccionados.appendChild(chip);
                });
            };

            // Actividades agregadas con Seguir: quedan pendientes hasta Guardar.
            var renderGrupos = function () {
                gruposSeccion.classList.toggle('hidden', grupos.length === 0);
                gruposContador.textContent = String(grupos.length);
                gruposLista.innerHTML = '';

                grupos.forEach(function (grupo, indice) {
                    var fila = document.createElement('li');
                    fila.className = 'flex items-start justify-between gap-3 px-4 py-2.5';

                    var detalle = document.createElement('div');
                    detalle.className = 'min-w-0';

                    var nombre = document.createElement('p');
                    nombre.className = 'text-[12.5px] font-semibold text-slate-800';
                    nombre.textContent = grupo.actividad;

                    var horario = document.createElement('p');
                    horario.className = 'mt-0.5 text-[11px] text-slate-500';
                    horario.textContent = grupo.hora_inicio + '–' + grupo.hora_fin + ' · '
                        + grupo.cupos + (Number(grupo.cupos) === 1 ? ' cupo' : ' cupos');

                    var dias = document.createElement('p');
                    dias.className = 'mt-0.5 text-[11px] text-slate-500';
                    dias.textContent = grupo.fechas.map(etiquetaFecha).join(', ');

                    detalle.appendChild(nombre);
                    detalle.appendChild(horario);
                    detalle.appendChild(dias);

                    var quitar = document.createElement('button');
                    quitar.type = 'button';
                    quitar.setAttribute('data-quitar-grupo', String(indice));
                    quitar.setAttribute('aria-label', 'Quitar ' + grupo.actividad);
                    quitar.className = 'shrink-0 rounded-md border border-slate-200 px-2 py-1 text-[11px] font-semibold text-rose-600 transition-colors';
                    quitar.innerHTML = '<i class="bi bi-x-lg"></i>';

                    fila.appendChild(detalle);
                    fila.appendChild(quitar);
                    gruposLista.appendChild(fila);
                });
            };

            var horarioValido = function () {
                var inicio = valorHorario('hora_inicio');
                var fin = valorHorario('hora_fin');
                var cupos = parseInt(valorHorario('cupos'), 10);

                if (fin <= inicio) {
                    ayudaCalendario.textContent = 'La hora de término debe ser posterior a la de inicio.';
                    return false;
                }

                if (!cupos || cupos < 1) {
                    ayudaCalendario.textContent = 'Indica al menos un cupo para las fechas marcadas.';
                    return false;
                }

                return true;
            };

            // Agrega la selección actual (actividad + días + horario) a la lista.
            var agregarGrupoActual = function () {
                var fechas = Array.from(fechasMarcadas).sort();

                if (!selectActividad.value || fechas.length === 0 || !horarioValido()) {
                    return false;
                }

                var opcion = selectActividad.options[selectActividad.selectedIndex];

                grupos.push({
                    actividad_id: Number(selectActividad.value),
                    actividad: opcion ? opcion.text.trim() : 'Actividad',
                    hora_inicio: valorHorario('hora_inicio'),
                    hora_fin: valorHorario('hora_fin'),
                    cupos: parseInt(valorHorario('cupos'), 10),
                    fechas: fechas,
                });

                fechas.forEach(function (fecha) {
                    fechasEnGrupos.add(fecha);
                    pintarDia(fecha);
                });

                fechasMarcadas.clear();

                renderGrupos();
                actualizarFechas();
                return true;
            };

            // El servidor recibe una fecha y su horario por cada bloque agregado.
            var generarOcultos = function () {
                contenedorHorarios.innerHTML = '';

                grupos.forEach(function (grupo) {
                    grupo.fechas.forEach(function (fecha) {
                        var ocultoFecha = document.createElement('input');
                        ocultoFecha.type = 'hidden';
                        ocultoFecha.name = 'fechas[]';
                        ocultoFecha.value = fecha;
                        contenedorHorarios.appendChild(ocultoFecha);

                        [['actividad_id', grupo.actividad_id],
                         ['hora_inicio', grupo.hora_inicio],
                         ['hora_fin', grupo.hora_fin],
                         ['cupos', grupo.cupos]].forEach(function (par) {
                            var input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'horario[' + fecha + '][' + par[0] + ']';
                            input.value = par[1];
                            contenedorHorarios.appendChild(input);
                        });
                    });
                });
            };

            var actualizarFechas = function () {
                var total = fechasMarcadas.size;

                contadorFechas.textContent = total + (total === 1 ? ' fecha' : ' fechas');
                sinFechas.classList.toggle('hidden', total > 0);
                Array.prototype.forEach.call(botonesEnvio, function (boton) {
                    boton.disabled = total === 0 && grupos.length === 0;
                });

                if (total > 0) {
                    ayudaCalendario.textContent = 'Se ' + (total === 1 ? 'agregará 1 fecha' : 'agregarán ' + total + ' fechas')
                        + ' al usar Seguir o Guardar.';
                } else if (grupos.length > 0) {
                    ayudaCalendario.textContent = 'Marca más días o presiona Guardar para terminar.';
                } else {
                    ayudaCalendario.textContent = 'Pulsa un día para agregarlo. Vuelve a pulsarlo para quitarlo.';
                }

                renderDias();
            };

            // Seguir solo acumula: no envía nada al servidor.
            var seguirAgregando = function () {
                if (!selectActividad.value) {
                    selectActividad.reportValidity();
                    ayudaCalendario.textContent = 'Elige la actividad antes de usar Seguir.';
                    return;
                }

                if (fechasMarcadas.size === 0) {
                    ayudaCalendario.textContent = 'Marca al menos un día para agregarlo a la agenda.';
                    return;
                }

                if (agregarGrupoActual()) {
                    ayudaCalendario.textContent = 'Actividad agregada. Puedes marcar más días o elegir otra actividad.';
                }
            };

            var alternarFecha = function (fecha) {
                if (fechasEnGrupos.has(fecha)) {
                    ayudaCalendario.textContent = 'Esa fecha ya está agregada. Quítala desde la lista para cambiarla.';
                    return;
                }

                if (fechasMarcadas.has(fecha)) {
                    fechasMarcadas.delete(fecha);
                } else {
                    fechasMarcadas.add(fecha);
                }

                pintarDia(fecha);
                actualizarFechas();
            };

            var renderCalendario = function () {
                var mes = parseInt(selectMes.value, 10);
                var anio = parseInt(inputAnio.value, 10);

                calendario.innerHTML = '';

                if (!mes || !anio || anio < 2020 || anio > 2100) {
                    actualizarFechas();
                    return;
                }

                var prefijo = anio + '-' + String(mes).padStart(2, '0');

                // Al cambiar de período, las fechas de otros meses dejan de servir.
                var fuera = [];

                fechasMarcadas.forEach(function (fecha) {
                    if (fecha.indexOf(prefijo + '-') !== 0) fuera.push(fecha);
                });

                fuera.forEach(function (fecha) {
                    fechasMarcadas.delete(fecha);
                });

                tituloCalendario.textContent = selectMes.options[selectMes.selectedIndex].text + ' ' + anio;

                var totalDias = new Date(anio, mes, 0).getDate();
                var huecos = (new Date(anio, mes - 1, 1).getDay() + 6) % 7;

                for (var i = 0; i < huecos; i++) {
                    var vacio = document.createElement('span');
                    vacio.className = 'h-9';
                    calendario.appendChild(vacio);
                }

                for (var dia = 1; dia <= totalDias; dia++) {
                    var fecha = prefijo + '-' + String(dia).padStart(2, '0');
                    var boton = document.createElement('button');

                    boton.type = 'button';
                    boton.textContent = dia;
                    boton.setAttribute('data-dia-calendario', fecha);
                    boton.className = claseDia(fecha);
                    boton.addEventListener('click', function () {
                        alternarFecha(this.getAttribute('data-dia-calendario'));
                    });

                    calendario.appendChild(boton);
                }

                actualizarFechas();
            };

            // Apertura manual del asistente: se empieza como la primera vez.
            var mesInicial = @json((int) $mes);
            var anioInicial = @json((int) $anio);

            var prepararNuevaAgenda = function () {
                grupos = [];
                fechasEnGrupos.clear();
                fechasMarcadas.clear();
                selectActividad.value = '';
                usuario.value = '';
                selectMes.value = String(mesInicial);
                inputAnio.value = String(anioInicial);

                Array.prototype.forEach.call(camposHorario, function (input) {
                    var campo = input.getAttribute('data-campo');

                    input.value = campo === 'cupos' ? '1' : (campo === 'hora_inicio' ? '08:00' : '12:00');
                });

                renderGrupos();
                actualizarResumen();
                irPaso(1);
            };

            document.querySelectorAll('[data-modal-open="nuevaAgenda"]').forEach(function (boton) {
                boton.addEventListener('click', prepararNuevaAgenda);
            });

            var actualizarResumen = function () {
                var opcionUsuario = usuario.options[usuario.selectedIndex];

                resumen.textContent = usuario.value && opcionUsuario
                    ? opcionUsuario.text.trim()
                    : 'Completa el profesional';
            };

            // Aviso informativo: el profesional ya tiene bloques en el período elegido.
            var actualizarAvisoExistente = function () {
                var total = usuario.value
                    ? (conteosAgenda[usuario.value + '-' + inputAnio.value + '-' + selectMes.value] || 0)
                    : 0;
                var mensaje = '';

                if (total) {
                    mensaje = 'Este profesional ya tiene ' + total
                        + (total === 1 ? ' bloque agendado' : ' bloques agendados')
                        + ' en ' + (nombresMeses[selectMes.value] || '') + ' ' + inputAnio.value
                        + '. Puedes crear otra agenda igualmente o elegir otro mes.';
                }

                Array.prototype.forEach.call(modal.querySelectorAll('[data-agenda-existente]'), function (aviso) {
                    aviso.classList.toggle('hidden', !mensaje);
                    aviso.querySelector('[data-agenda-existente-texto]').textContent = mensaje;
                });
            };

            usuario.addEventListener('change', actualizarAvisoExistente);
            selectMes.addEventListener('change', actualizarAvisoExistente);
            inputAnio.addEventListener('change', actualizarAvisoExistente);

            irPaso = function (paso) {
                Array.prototype.forEach.call(pasos, function (bloque) {
                    bloque.classList.toggle('hidden', bloque.getAttribute('data-paso') !== String(paso));
                });

                var enPrimero = paso === 1;

                textoPaso.textContent = enPrimero
                    ? 'Paso 1 de 2 · Elige el profesional'
                    : 'Paso 2 de 2 · Elige la actividad y las fechas';

                mostrarBoton(botonContinuar, enPrimero);
                mostrarBoton(botonesGuardar, !enPrimero);
                Array.prototype.forEach.call(botonesVolver, function (boton) {
                    mostrarBoton(boton, !enPrimero);
                });

                if (enPrimero) {
                    actualizarAvisoExistente();
                    actualizarFechas();
                } else {
                    actualizarResumen();
                    actualizarAvisoExistente();
                    renderCalendario();
                }
            };

            botonContinuar.addEventListener('click', function () {
                if (!usuario.value) {
                    usuario.reportValidity();
                    return;
                }

                irPaso(2);
            });

            // Guardar envía todo: lo agregado con Seguir y la selección pendiente.
            var formNuevaAgenda = document.getElementById('formNuevaAgenda');

            if (formNuevaAgenda) {
                formNuevaAgenda.addEventListener('submit', function (evento) {
                    if (fechasMarcadas.size > 0) {
                        if (!selectActividad.value) {
                            evento.preventDefault();
                            selectActividad.reportValidity();
                            ayudaCalendario.textContent = 'Elige la actividad de los días marcados o quita esas fechas.';
                            return;
                        }

                        if (!agregarGrupoActual()) {
                            evento.preventDefault();
                            return;
                        }
                    }

                    if (grupos.length === 0) {
                        evento.preventDefault();
                        ayudaCalendario.textContent = 'Agrega al menos una actividad con sus fechas.';
                        return;
                    }

                    var mes = parseInt(selectMes.value, 10);
                    var anio = parseInt(inputAnio.value, 10);
                    var prefijo = anio + '-' + String(mes).padStart(2, '0');
                    var ajenas = grupos.some(function (grupo) {
                        return grupo.fechas.some(function (fecha) {
                            return fecha.indexOf(prefijo + '-') !== 0;
                        });
                    });

                    if (ajenas) {
                        evento.preventDefault();
                        ayudaCalendario.textContent = 'Hay fechas agregadas de otro mes. Cambia el período o quítalas.';
                        return;
                    }

                    generarOcultos();
                });
            }

            // Cada día marcado se puede quitar desde su chip.
            diasSeleccionados.addEventListener('click', function (evento) {
                var boton = evento.target.closest('[data-quitar-fecha]');

                if (!boton) return;

                var fecha = boton.getAttribute('data-quitar-fecha');

                fechasMarcadas.delete(fecha);
                pintarDia(fecha);
                actualizarFechas();
            });

            // Seguir acumula la selección; quitar un grupo libera sus fechas.
            botonSeguir.addEventListener('click', seguirAgregando);

            gruposLista.addEventListener('click', function (evento) {
                var boton = evento.target.closest('[data-quitar-grupo]');

                if (!boton) return;

                grupos.splice(parseInt(boton.getAttribute('data-quitar-grupo'), 10), 1);
                fechasEnGrupos.clear();
                grupos.forEach(function (grupo) {
                    grupo.fechas.forEach(function (fecha) { fechasEnGrupos.add(fecha); });
                });

                renderGrupos();
                renderCalendario();
            });

            selectMes.addEventListener('change', renderCalendario);
            inputAnio.addEventListener('change', renderCalendario);

            Array.prototype.forEach.call(botonesVolver, function (boton) {
                boton.addEventListener('click', function () { irPaso(1); });
            });

            modal.querySelectorAll('[data-modal-close]').forEach(function (boton) {
                boton.addEventListener('click', function () { irPaso(1); });
            });

            // Si el formulario vuelve con errores, las fechas enviadas ya vienen marcadas.
            @json($fechasElegidas).forEach(function (fecha) {
                if (fecha) fechasMarcadas.add(fecha);
            });

            renderGrupos();
            irPaso(1);
        }

        // Edición de todos los días del profesional: agregar y quitar filas.
        document.querySelectorAll('[data-editor-agenda]').forEach(function (formularioAgenda) {
            var contenedor = formularioAgenda.querySelector('[data-bloques-agenda]');
            var plantilla = formularioAgenda.querySelector('template[data-plantilla-bloque]');
            var botonAgregar = formularioAgenda.querySelector('[data-agregar-bloque]');
            var indice = parseInt(formularioAgenda.getAttribute('data-siguiente-indice') || '0', 10);

            var actualizarQuitar = function () {
                var filas = contenedor.querySelectorAll('[data-bloque-agenda]');

                Array.prototype.forEach.call(filas, function (fila) {
                    fila.querySelector('[data-quitar-bloque]').disabled = filas.length === 1;
                });
            };

            botonAgregar.addEventListener('click', function () {
                var usados = Array.prototype.map.call(
                    contenedor.querySelectorAll('select[name$="[dia_semana]"]'),
                    function (select) { return select.value; }
                );
                var dia = '1';

                for (var numero = 1; numero <= 7; numero++) {
                    if (usados.indexOf(String(numero)) === -1) {
                        dia = String(numero);
                        break;
                    }
                }

                var temporal = document.createElement('div');
                temporal.innerHTML = plantilla.innerHTML.replace(/__INDICE__/g, String(indice++)).trim();

                var fila = temporal.firstElementChild;
                fila.querySelector('select[name$="[dia_semana]"]').value = dia;

                contenedor.appendChild(fila);
                actualizarQuitar();
            });

            contenedor.addEventListener('click', function (evento) {
                var boton = evento.target.closest('[data-quitar-bloque]');

                if (!boton) return;

                var filas = contenedor.querySelectorAll('[data-bloque-agenda]');

                if (filas.length <= 1) return;

                boton.closest('[data-bloque-agenda]').remove();
                actualizarQuitar();
            });

            actualizarQuitar();
        });

        if (formulario === 'agenda_nueva') {
            abrirModal('nuevaAgenda');

            if (huboErrorNuevo) irPaso(2);

            return;
        }

        var coincideProfesional = /^agenda_profesional_(\d+)$/.exec(formulario || '');
        if (coincideProfesional) {
            abrirModal('editarProfesional' + coincideProfesional[1]);
        }

        @if(session('import_errores'))
            abrirModal('importarAgendas');
        @endif

        if (formulario === 'agenda_das') {
            abrirModal('cargarAgendaDas');
        }
    });
</script>
@endpush
