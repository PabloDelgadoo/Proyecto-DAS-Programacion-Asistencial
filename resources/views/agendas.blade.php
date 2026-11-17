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
@endphp

@section('title', 'Agendas de profesionales')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Define la agenda semanal de cada profesional: día, horario, actividad y cupos.')

@section('actions')
    <a href="{{ route('programacion-anual.index') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-calendar3"></i> Programación anual
    </a>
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
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Bloques semanales</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ $totales['bloques'] }}
            </span>
            <p class="mt-3 text-[12px] text-slate-500">se repiten cada semana del mes</p>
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

    {{-- Bloques de agenda del período --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-calendar-week text-teal-500"></i>
                    Agenda de {{ $meses[$mes] }} {{ $anio }}
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    {{ $agendas->count() }} {{ $agendas->count() === 1 ? 'bloque configurado' : 'bloques configurados' }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="whitespace-nowrap px-6 py-3 text-left">Profesional</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Día</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Horario</th>
                        <th class="px-6 py-3 text-left">Actividad</th>
                        <th class="whitespace-nowrap px-6 py-3 text-center">Cupos</th>
                        <th class="whitespace-nowrap px-6 py-3 text-right">Horas del mes</th>
                        <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse($agendas as $agenda)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $agenda->usuario?->apellido }} {{ $agenda->usuario?->nombre }}
                                </p>
                                <p class="text-[12px] text-slate-500">
                                    {{ $agenda->usuario?->profesion ?: 'Sin profesión registrada' }}
                                </p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                                    {{ $agenda->nombreDia() }}
                                </span>
                            </td>
                            <td class="font-mono-das whitespace-nowrap px-6 py-4 font-semibold text-slate-700">
                                {{ $hora($agenda->hora_inicio) }} – {{ $hora($agenda->hora_fin) }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $agenda->actividad?->nombre ?? 'Sin actividad' }}</p>
                                @if($agenda->actividad?->tipoActividad)
                                    <p class="text-[12px] text-slate-500">{{ $agenda->actividad->tipoActividad->nombre }}</p>
                                @endif
                            </td>
                            <td class="font-mono-das px-6 py-4 text-center font-semibold text-slate-700">
                                {{ $agenda->cupos }}
                            </td>
                            <td class="font-mono-das whitespace-nowrap px-6 py-4 text-right">
                                {{ number_format($agenda->horasDelMes(), 2, ',', '.') }} h
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" data-modal-open="editarAgenda{{ $agenda->id }}"
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1.5 text-[12px] font-semibold text-teal-700 transition-colors hover:bg-teal-100">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </button>
                                    <form action="{{ route('agendas.destroy', $agenda) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar este bloque de agenda?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[12px] font-semibold text-rose-700 transition-colors hover:bg-rose-100"
                                                aria-label="Eliminar bloque">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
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

{{-- Modal: editar un bloque existente --}}
@foreach($agendas as $agenda)
    @php
        $idA = $agenda->id;
        $conError = $errors->any() && old('formulario') === 'agenda_editar_' . $idA;
        $valor = fn ($campo, $actual) => $conError ? old($campo) : $actual;
        $actividadActualEnLista = $tiposActividad->flatMap->actividades->contains('id', $agenda->actividad_id);
    @endphp

    <div id="editarAgenda{{ $idA }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('agendas.update', $idA) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="formulario" value="agenda_editar_{{ $idA }}">

                <div class="flex items-start justify-between gap-3 bg-slate-800 px-6 py-4">
                    <div>
                        <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                            <i class="bi bi-calendar-week"></i> Editar bloque de agenda
                        </h2>
                        <p class="mt-0.5 text-[12.5px] text-slate-300">
                            {{ $agenda->usuario?->apellido }} {{ $agenda->usuario?->nombre }} ·
                            {{ $agenda->nombreDia() }} {{ $hora($agenda->hora_inicio) }}–{{ $hora($agenda->hora_fin) }} h
                        </p>
                    </div>
                    <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="px-6 py-5">
                    @if($conError)
                        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="usuarioA{{ $idA }}" class="{{ $claseLabel }}">Profesional</label>
                            <select name="usuario_id" id="usuarioA{{ $idA }}" class="{{ $claseInput }}" required>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" @selected($valor('usuario_id', $agenda->usuario_id) == $usuario->id)>
                                        {{ $usuario->apellido }} {{ $usuario->nombre }}
                                        @if($usuario->establecimientoAsignado) — {{ $usuario->establecimientoAsignado->nombre }}@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="actividadA{{ $idA }}" class="{{ $claseLabel }}">Actividad</label>
                            <select name="actividad_id" id="actividadA{{ $idA }}" class="{{ $claseInput }}" required>
                                @if(!$actividadActualEnLista && $agenda->actividad)
                                    <option value="{{ $agenda->actividad_id }}" @selected($valor('actividad_id', $agenda->actividad_id) == $agenda->actividad_id)>
                                        {{ $agenda->actividad->nombre }} (actual)
                                    </option>
                                @endif
                                @foreach($tiposActividad as $tipo)
                                    @if($tipo->actividades->isNotEmpty())
                                        <optgroup label="{{ $tipo->nombre }}">
                                            @foreach($tipo->actividades as $actividad)
                                                <option value="{{ $actividad->id }}" @selected($valor('actividad_id', $agenda->actividad_id) == $actividad->id)>
                                                    {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="diaA{{ $idA }}" class="{{ $claseLabel }}">Día de la semana</label>
                            <select name="dia_semana" id="diaA{{ $idA }}" class="{{ $claseInput }}" required>
                                @foreach($dias as $numero => $nombreDia)
                                    <option value="{{ $numero }}" @selected($valor('dia_semana', $agenda->dia_semana) == $numero)>
                                        {{ $nombreDia }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="cuposA{{ $idA }}" class="{{ $claseLabel }}">Cupos por bloque</label>
                            <input type="number" name="cupos" id="cuposA{{ $idA }}" class="{{ $claseInput }} font-mono-das"
                                   min="1" max="999" value="{{ $valor('cupos', $agenda->cupos) }}" required>
                        </div>

                        <div>
                            <label for="inicioA{{ $idA }}" class="{{ $claseLabel }}">Hora de inicio</label>
                            <input type="time" name="hora_inicio" id="inicioA{{ $idA }}" class="{{ $claseInput }} font-mono-das"
                                   value="{{ $valor('hora_inicio', $hora($agenda->hora_inicio)) }}" required>
                        </div>

                        <div>
                            <label for="finA{{ $idA }}" class="{{ $claseLabel }}">Hora de término</label>
                            <input type="time" name="hora_fin" id="finA{{ $idA }}" class="{{ $claseInput }} font-mono-das"
                                   value="{{ $valor('hora_fin', $hora($agenda->hora_fin)) }}" required>
                        </div>

                        <div>
                            <label for="mesA{{ $idA }}" class="{{ $claseLabel }}">Mes</label>
                            <select name="mes" id="mesA{{ $idA }}" class="{{ $claseInput }}" required>
                                @foreach($meses as $numero => $nombreMes)
                                    <option value="{{ $numero }}" @selected($valor('mes', $agenda->mes) == $numero)>{{ $nombreMes }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="anioA{{ $idA }}" class="{{ $claseLabel }}">Año</label>
                            <input type="number" name="anio" id="anioA{{ $idA }}" class="{{ $claseInput }} font-mono-das"
                                   min="2020" max="2100" value="{{ $valor('anio', $agenda->anio) }}" required>
                        </div>
                    </div>

                    <p class="mt-3 text-[12px] text-slate-500">
                        El bloque se repite todos los {{ mb_strtolower($agenda->nombreDia()) }} del mes seleccionado.
                    </p>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                        <i class="bi bi-check-lg"></i> Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Modal: crear un bloque nuevo --}}
@php
    $conErrorNuevo = $errors->any() && old('formulario') === 'agenda_nueva';
    $valorNuevo = fn ($campo, $actual) => $conErrorNuevo ? old($campo) : $actual;
@endphp

<div id="nuevaAgenda" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('agendas.store') }}" method="POST">
            @csrf
            <input type="hidden" name="formulario" value="agenda_nueva">

            <div class="flex items-start justify-between gap-3 bg-slate-800 px-6 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-calendar-plus"></i> Nuevo bloque de agenda
                    </h2>
                    <p class="mt-0.5 text-[12.5px] text-slate-300">
                        El bloque se repetirá todas las semanas del mes elegido.
                    </p>
                </div>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="px-6 py-5">
                @if($conErrorNuevo)
                    <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="usuarioNuevo" class="{{ $claseLabel }}">Profesional</label>
                        <select name="usuario_id" id="usuarioNuevo" class="{{ $claseInput }}" required>
                            <option value="" disabled @selected(!$valorNuevo('usuario_id', null))>Selecciona un profesional</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" @selected($valorNuevo('usuario_id', null) == $usuario->id)>
                                    {{ $usuario->apellido }} {{ $usuario->nombre }}
                                    @if($usuario->establecimientoAsignado) — {{ $usuario->establecimientoAsignado->nombre }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="actividadNueva" class="{{ $claseLabel }}">Actividad</label>
                        <select name="actividad_id" id="actividadNueva" class="{{ $claseInput }}" required>
                            <option value="" disabled @selected(!$valorNuevo('actividad_id', null))>Selecciona una actividad</option>
                            @foreach($tiposActividad as $tipo)
                                @if($tipo->actividades->isNotEmpty())
                                    <optgroup label="{{ $tipo->nombre }}">
                                        @foreach($tipo->actividades as $actividad)
                                            <option value="{{ $actividad->id }}" @selected($valorNuevo('actividad_id', null) == $actividad->id)>
                                                {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="diaNuevo" class="{{ $claseLabel }}">Día de la semana</label>
                        <select name="dia_semana" id="diaNuevo" class="{{ $claseInput }}" required>
                            @foreach($dias as $numero => $nombreDia)
                                <option value="{{ $numero }}" @selected($valorNuevo('dia_semana', 1) == $numero)>{{ $nombreDia }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cuposNuevos" class="{{ $claseLabel }}">Cupos por bloque</label>
                        <input type="number" name="cupos" id="cuposNuevos" class="{{ $claseInput }} font-mono-das"
                               min="1" max="999" value="{{ $valorNuevo('cupos', 1) }}" required>
                    </div>

                    <div>
                        <label for="inicioNuevo" class="{{ $claseLabel }}">Hora de inicio</label>
                        <input type="time" name="hora_inicio" id="inicioNuevo" class="{{ $claseInput }} font-mono-das"
                               value="{{ $valorNuevo('hora_inicio', '08:00') }}" required>
                    </div>

                    <div>
                        <label for="finNuevo" class="{{ $claseLabel }}">Hora de término</label>
                        <input type="time" name="hora_fin" id="finNuevo" class="{{ $claseInput }} font-mono-das"
                               value="{{ $valorNuevo('hora_fin', '12:00') }}" required>
                    </div>

                    <div>
                        <label for="mesNuevo" class="{{ $claseLabel }}">Mes</label>
                        <select name="mes" id="mesNuevo" class="{{ $claseInput }}" required>
                            @foreach($meses as $numero => $nombreMes)
                                <option value="{{ $numero }}" @selected($valorNuevo('mes', $mes) == $numero)>{{ $nombreMes }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="anioNuevo" class="{{ $claseLabel }}">Año</label>
                        <input type="number" name="anio" id="anioNuevo" class="{{ $claseInput }} font-mono-das"
                               min="2020" max="2100" value="{{ $valorNuevo('anio', $anio) }}" required>
                    </div>
                </div>

                <p class="mt-3 text-[12px] text-slate-500">
                    No se permiten dos bloques del mismo profesional que se superpongan en el mismo día.
                </p>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-check-lg"></i> Crear bloque
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var formulario = @json(old('formulario'));

        if (formulario === 'agenda_nueva') {
            abrirModal('nuevaAgenda');
            return;
        }

        var coincide = /^agenda_editar_(\d+)$/.exec(formulario || '');
        if (coincide) {
            abrirModal('editarAgenda' + coincide[1]);
        }
    });
</script>
@endif
@endpush
