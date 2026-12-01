@extends('layouts.app')

@php
    $esAdmin = Auth::user()?->rol === 'Administrador';
    $usuarios = $usuarios ?? collect();
    $consultas = $consultas ?? collect();
    $establecimientos = $establecimientos ?? collect();

    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
        4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
        7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre',
        10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBotonSecundario = 'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50';

    $totalProgramadas = (float) ($totales['programadas'] ?? 0);
    $totalEjecutadas = (float) ($totales['ejecutadas'] ?? 0);
    $totalAsignaciones = (int) ($totales['asignaciones'] ?? $asignaciones->total());
    $totalPendientes = max(0, $totalProgramadas - $totalEjecutadas);
    $cumplimientoGlobal = $totalProgramadas > 0 ? min(100, (int) round($totalEjecutadas / $totalProgramadas * 100)) : 0;

    $filtros = $filtros ?? [];
    $hayFiltros = collect($filtros)->filter(fn ($valor) => filled($valor))->isNotEmpty();

    $hoy = now('America/Santiago')->startOfDay();
@endphp

@section('title', 'Asignación de Tareas')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Control mensual de horas programadas y ejecutadas.')

@section('actions')
    @if($esAdmin)
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Volver al dashboard
        </a>

        <button type="button" data-modal-open="nuevaAsignacion"
                class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
            <i class="bi bi-plus-circle"></i> Crear tarea
        </button>
    @endif
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas programadas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ number_format($totalProgramadas, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">
                {{ $hayFiltros ? 'Total con los filtros aplicados' : ($esAdmin ? 'Total de todas las tareas' : 'Total definido en tus tareas') }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas ejecutadas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-emerald-600">
                {{ number_format($totalEjecutadas, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">Horas ya registradas</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas pendientes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $totalPendientes > 0 ? 'text-amber-600' : 'text-slate-900' }}">
                {{ number_format($totalPendientes, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">
                {{ $totalPendientes > 0 ? 'Aún quedan por registrar' : 'Todo registrado' }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cumplimiento global</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $cumplimientoGlobal >= 100 ? 'text-emerald-600' : 'text-slate-900' }}">
                {{ $cumplimientoGlobal }}%
            </span>
            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $cumplimientoGlobal >= 100 ? 'bg-emerald-500' : 'bg-teal-500' }}"
                     style="width: {{ $cumplimientoGlobal }}%;"></div>
            </div>
        </div>
    </div>

    @if($esAdmin)
        <form method="GET" action="{{ route('asignacion-horas.index') }}"
              class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-[15px] font-bold text-slate-900">Filtros</h2>
                    <p class="mt-0.5 text-[12.5px] text-slate-500">Acota las tareas por actividad, profesional, período o estado.</p>
                </div>
                @if($hayFiltros)
                    <a href="{{ route('asignacion-horas.index') }}"
                       class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teal-700 transition-colors hover:text-teal-800">
                        <i class="bi bi-x-circle"></i> Limpiar filtros
                    </a>
                @endif
            </div>

            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                <div>
                    <label for="buscar" class="{{ $claseLabel }}">Buscar actividad</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $filtros['buscar'] ?? '' }}"
                           placeholder="Ej: consejería" class="{{ $claseInput }}">
                </div>

                <div>
                    <label for="establecimiento_id" class="{{ $claseLabel }}">Establecimiento</label>
                    <select id="establecimiento_id" name="establecimiento_id" class="{{ $claseInput }}">
                        <option value="">Todos</option>
                        @foreach($establecimientos as $establecimiento)
                            <option value="{{ $establecimiento->id }}"
                                    @selected((string) ($filtros['establecimiento_id'] ?? '') === (string) $establecimiento->id)>
                                {{ $establecimiento->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="usuario_id" class="{{ $claseLabel }}">Profesional</label>
                    <select id="usuario_id" name="usuario_id" class="{{ $claseInput }}">
                        <option value="">Todos</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}"
                                    @selected((string) ($filtros['usuario_id'] ?? '') === (string) $usuario->id)>
                                {{ $usuario->nombre }} {{ $usuario->apellido }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="mes" class="{{ $claseLabel }}">Mes</label>
                    <select id="mes" name="mes" class="{{ $claseInput }}">
                        <option value="">Todos</option>
                        @foreach($meses as $numero => $nombreMes)
                            <option value="{{ $numero }}" @selected((string) ($filtros['mes'] ?? '') === (string) $numero)>
                                {{ $nombreMes }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="anio" class="{{ $claseLabel }}">Año</label>
                    <select id="anio" name="anio" class="{{ $claseInput }}">
                        <option value="">Todos</option>
                        @foreach($anios as $anio)
                            <option value="{{ $anio }}" @selected((string) ($filtros['anio'] ?? '') === (string) $anio)>
                                {{ $anio }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="estado" class="{{ $claseLabel }}">Estado</label>
                    <select id="estado" name="estado" class="{{ $claseInput }}">
                        <option value="">Todos</option>
                        <option value="completada" @selected(($filtros['estado'] ?? '') === 'completada')>Completadas</option>
                        <option value="seguimiento" @selected(($filtros['estado'] ?? '') === 'seguimiento')>En seguimiento</option>
                        <option value="vencida" @selected(($filtros['estado'] ?? '') === 'vencida')>Vencidas</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white transition-colors hover:bg-teal-700">
                    <i class="bi bi-funnel"></i> Aplicar filtros
                </button>
                <a href="{{ route('asignacion-horas.index') }}" class="{{ $claseBotonSecundario }}">
                    Restablecer
                </a>
                <span class="ml-auto text-[12.5px] text-slate-500">
                    {{ $totalAsignaciones }} {{ $totalAsignaciones === 1 ? 'tarea' : 'tareas' }}
                    {{ $hayFiltros ? 'con los filtros aplicados' : 'en total' }}
                </span>
            </div>
        </form>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div>
            <h2 class="text-[15px] font-bold text-slate-900">Cumplimiento mensual</h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">Resumen de las horas registradas por periodo.</p>
        </div>

        <span class="inline-flex items-center rounded-md border border-teal-200 bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-teal-700">
            {{ $totalAsignaciones }} {{ $totalAsignaciones === 1 ? 'asignación' : 'asignaciones' }}
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse" style="min-width: {{ $esAdmin ? 1000 : 860 }}px">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                    @if($esAdmin)
                        <th class="whitespace-nowrap px-6 py-3 text-left">Usuario</th>
                    @endif
                    <th class="whitespace-nowrap px-6 py-3 text-left">Tarea</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Periodo</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Programadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Ejecutadas</th>
                    @if($esAdmin)
                        <th class="whitespace-nowrap px-6 py-3 text-left">Pendientes</th>
                    @endif
                    <th class="min-w-[160px] px-6 py-3 text-left">Cumplimiento</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Fecha límite</th>
                    <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                @forelse($asignaciones as $asignacion)
                    @php
                        $programadas = (float) ($asignacion->horas_programadas ?? 0);
                        $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);

                        $pendientes = max(0, $programadas - $ejecutadas);

                        $porcentaje = $programadas > 0
                            ? round(($ejecutadas / $programadas) * 100)
                            : 0;

                        $porcentajeBarra = min(100, max(0, $porcentaje));

                        // Estado de la tarea según sus horas y su fecha límite
                        $limite = $asignacion->fecha_limite
                            ? \Carbon\Carbon::parse($asignacion->fecha_limite)->startOfDay()
                            : null;
                        $completada = $programadas > 0 && $ejecutadas >= $programadas;
                        $diasRestantes = $limite ? (int) $hoy->diffInDays($limite, false) : null;

                        if ($completada) {
                            [$barraColor, $limiteTexto, $limiteColor] = ['bg-emerald-500', 'Completada', 'text-emerald-600'];
                        } elseif ($diasRestantes === null) {
                            [$barraColor, $limiteTexto, $limiteColor] = ['bg-teal-500', 'Sin fecha límite', 'text-slate-400'];
                        } elseif ($diasRestantes < 0) {
                            $barraColor = 'bg-rose-500';
                            $limiteTexto = 'Venció hace ' . abs($diasRestantes) . (abs($diasRestantes) === 1 ? ' día' : ' días');
                            $limiteColor = 'text-rose-600';
                        } elseif ($diasRestantes === 0) {
                            [$barraColor, $limiteTexto, $limiteColor] = ['bg-amber-500', 'Vence hoy', 'text-amber-600'];
                        } elseif ($diasRestantes <= 3) {
                            $barraColor = 'bg-amber-500';
                            $limiteTexto = 'Vence en ' . $diasRestantes . ($diasRestantes === 1 ? ' día' : ' días');
                            $limiteColor = 'text-amber-600';
                        } else {
                            $barraColor = 'bg-teal-500';
                            $limiteTexto = 'Vence en ' . $diasRestantes . ' días';
                            $limiteColor = 'text-slate-500';
                        }
                    @endphp

                    <tr class="transition-colors hover:bg-slate-50">
                        {{-- Usuario: solo visible para administrador --}}
                        @if($esAdmin)
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $asignacion->usuario?->nombre ?? 'Usuario eliminado' }}
                                </p>
                                <p class="text-[12px] text-slate-500">
                                    {{ $asignacion->usuario?->apellido ?? '' }}
                                </p>
                            </td>
                        @endif

                        {{-- Tarea --}}
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}
                            </p>
                            @if($asignacion->actividad?->tipoActividad)
                                <p class="text-[12px] text-slate-500">
                                    {{ $asignacion->actividad->tipoActividad->nombre }}
                                </p>
                            @endif
                        </td>

                        {{-- Período --}}
                        <td class="font-mono-das whitespace-nowrap px-6 py-4 font-semibold text-slate-700">
                            {{ $meses[$asignacion->mes] ?? 'Mes no válido' }}
                            {{ $asignacion->anio }}
                        </td>

                        {{-- Horas programadas --}}
                        <td class="font-mono-das whitespace-nowrap px-6 py-4">
                            {{ number_format($programadas, 2, ',', '.') }} h
                        </td>

                        {{-- Horas ejecutadas --}}
                        <td class="font-mono-das whitespace-nowrap px-6 py-4">
                            {{ number_format($ejecutadas, 2, ',', '.') }} h
                        </td>

                        {{-- Horas pendientes (solo administrador) --}}
                        @if($esAdmin)
                            <td class="font-mono-das whitespace-nowrap px-6 py-4">
                                {{ number_format($pendientes, 2, ',', '.') }} h
                            </td>
                        @endif

                        {{-- Cumplimiento --}}
                        <td class="min-w-[160px] px-6 py-4">
                            <div class="mb-1.5 flex items-center justify-between">
                                <span class="font-mono-das text-[11.5px] font-semibold text-slate-600">
                                    {{ $porcentaje }}%
                                </span>
                            </div>

                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $barraColor }}" style="width: {{ $porcentajeBarra }}%;"></div>
                            </div>
                        </td>

                        {{-- Fecha límite y días restantes --}}
                        <td class="whitespace-nowrap px-6 py-4">
                            <p class="font-mono-das text-slate-700">
                                {{ $asignacion->fecha_limite
                                    ? \Carbon\Carbon::parse($asignacion->fecha_limite)->format('d/m/Y')
                                    : 'Sin fecha' }}
                            </p>
                            <p class="text-[11.5px] font-semibold {{ $limiteColor }}">{{ $limiteTexto }}</p>
                        </td>

                        {{-- Botón para abrir el modal: el admin edita, el usuario registra sus horas --}}
                        <td class="px-6 py-4 text-center">
                            @if($esAdmin)
                                <button type="button" data-modal-open="editarTarea{{ $asignacion->id }}"
                                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1.5 text-[12px] font-semibold text-teal-700 transition-colors hover:bg-teal-100">
                                    <i class="bi bi-pencil-square"></i> Editar tarea
                                </button>
                            @elseif($pendientes > 0)
                                <button type="button" data-modal-open="registrarHoras{{ $asignacion->id }}"
                                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-teal-600 px-2.5 py-1.5 text-[12px] font-semibold text-white transition-colors hover:bg-teal-700">
                                    <i class="bi bi-plus-circle"></i> Registrar horas
                                </button>
                            @else
                                <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-md bg-emerald-50 px-2 py-1 text-[11.5px] font-bold text-emerald-700">
                                    <i class="bi bi-check2-circle"></i> Completada
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $esAdmin ? 9 : 8 }}" class="px-6 py-12 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center">
                                <span class="flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                                    <i class="bi {{ $hayFiltros ? 'bi-search' : 'bi-calendar2-x' }}"></i>
                                </span>
                                @if($hayFiltros)
                                    <p class="mt-3 text-[15px] font-bold text-slate-600">Sin resultados con esos filtros</p>
                                    <p class="text-[13px] text-slate-500">Prueba con otro profesional, período o estado.</p>
                                    <a href="{{ route('asignacion-horas.index') }}"
                                       class="mt-3 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teal-700 transition-colors hover:text-teal-800">
                                        <i class="bi bi-x-circle"></i> Limpiar filtros
                                    </a>
                                @else
                                    <p class="mt-3 text-[15px] font-bold text-slate-600">Sin tareas asignadas</p>
                                    <p class="text-[13px] text-slate-500">Todavía no hay horas registradas para este período.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($asignaciones->hasPages())
        <div class="border-t border-slate-100 px-6 py-4">
            {{ $asignaciones->links() }}
        </div>
    @endif
    </div>
</div>

@if($esAdmin)
    {{-- Modales: editar una tarea completa (usuario, actividad, período, fecha límite y horas) --}}
    @foreach($asignaciones as $asignacion)
        @php
            $idT = $asignacion->id;
            // Si este formulario tuvo errores, se muestran los datos que se habían escrito
            $conError = $errors->any() && old('formulario') === 'editar_' . $idT;
            $valor = fn ($campo, $actual) => $conError ? old($campo) : $actual;
            $actividadActualEnLista = $tiposActividad->flatMap->actividades->contains('id', $asignacion->actividad_id);
        @endphp
        <div id="editarTarea{{ $idT }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <form action="{{ route('asignacion-horas.update', $idT) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Sirve para saber que los errores vienen de este formulario --}}
                    <input type="hidden" name="formulario" value="editar_{{ $idT }}">

                    <div class="flex items-start justify-between gap-3 bg-slate-800 px-6 py-4">
                        <div>
                            <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                                <i class="bi bi-pencil-square"></i> Editar tarea
                            </h2>
                            <p class="mt-0.5 text-[12.5px] text-slate-300">
                                {{ $asignacion->actividad?->nombre ?? 'Sin actividad' }} ·
                                {{ $asignacion->usuario?->nombre ?? 'Usuario' }} {{ $asignacion->usuario?->apellido ?? '' }}
                            </p>
                        </div>
                        <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="px-6 py-5">
                        {{-- Errores del formulario, para que se vean dentro de la ventana --}}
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
                            <div>
                                <label for="usuario_id{{ $idT }}" class="{{ $claseLabel }}">Usuario</label>
                                <select name="usuario_id" id="usuario_id{{ $idT }}" class="{{ $claseInput }}" required>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}" @selected($valor('usuario_id', $asignacion->usuario_id) == $usuario->id)>
                                            {{ $usuario->nombre }} {{ $usuario->apellido ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="actividad_id{{ $idT }}" class="{{ $claseLabel }}">Actividad</label>
                                <select name="actividad_id" id="actividad_id{{ $idT }}" class="{{ $claseInput }}" required>
                                    {{-- Si la actividad actual ya no está activa, igual se muestra para no perderla --}}
                                    @if(!$actividadActualEnLista && $asignacion->actividad)
                                        <option value="{{ $asignacion->actividad_id }}" @selected($valor('actividad_id', $asignacion->actividad_id) == $asignacion->actividad_id)>
                                            {{ $asignacion->actividad->nombre }} (actual)
                                        </option>
                                    @endif
                                    @foreach($tiposActividad as $tipo)
                                        @if($tipo->actividades->isNotEmpty())
                                            <optgroup label="{{ $tipo->nombre }}">
                                                @foreach($tipo->actividades as $actividad)
                                                    <option value="{{ $actividad->id }}" @selected($valor('actividad_id', $asignacion->actividad_id) == $actividad->id)>
                                                        {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="programadas{{ $idT }}" class="{{ $claseLabel }}">
                                    <i class="bi bi-calendar-check mr-1 text-teal-600"></i> Horas programadas
                                </label>
                                <input type="number" name="horas_programadas" id="programadas{{ $idT }}"
                                       class="{{ $claseInput }} font-mono-das"
                                       value="{{ $valor('horas_programadas', $asignacion->horas_programadas) }}"
                                       min="0" max="9999" step="0.01" required>
                            </div>

                            <div>
                                <label for="ejecutadas{{ $idT }}" class="{{ $claseLabel }}">
                                    <i class="bi bi-check-circle mr-1 text-emerald-600"></i> Horas ejecutadas
                                </label>
                                <input type="number" name="horas_ejecutadas" id="ejecutadas{{ $idT }}"
                                       class="{{ $claseInput }} font-mono-das"
                                       value="{{ $valor('horas_ejecutadas', $asignacion->horas_ejecutadas) }}"
                                       min="0" max="9999" step="0.01" required>
                            </div>

                            <div>
                                <label for="mes{{ $idT }}" class="{{ $claseLabel }}">Mes</label>
                                <select name="mes" id="mes{{ $idT }}" class="{{ $claseInput }}" required>
                                    @foreach($meses as $numero => $nombreMes)
                                        <option value="{{ $numero }}" @selected($valor('mes', $asignacion->mes) == $numero)>
                                            {{ $nombreMes }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="anio{{ $idT }}" class="{{ $claseLabel }}">Año</label>
                                <input type="number" name="anio" id="anio{{ $idT }}" class="{{ $claseInput }}"
                                       min="2020" max="2100"
                                       value="{{ $valor('anio', $asignacion->anio) }}" required>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="fecha_limite{{ $idT }}" class="{{ $claseLabel }}">Fecha límite</label>
                                <input type="date" name="fecha_limite" id="fecha_limite{{ $idT }}" class="{{ $claseInput }}"
                                       value="{{ $valor('fecha_limite', $asignacion->fecha_limite ? \Carbon\Carbon::parse($asignacion->fecha_limite)->format('Y-m-d') : '') }}"
                                       required>
                            </div>
                        </div>

                        <p class="mt-3 text-[12px] text-slate-500">
                            Si cambias el usuario, al nuevo trabajador le llega el aviso de tarea asignada.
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

    {{-- Modal: crear una tarea nueva --}}
    <div id="nuevaAsignacion" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('asignacion-horas.store') }}" method="POST">
                @csrf
                {{-- Sirve para saber que los errores vienen de este formulario --}}
                <input type="hidden" name="formulario" value="nueva_asignacion">

                <div class="flex items-start justify-between gap-3 bg-slate-800 px-6 py-4">
                    <div>
                        <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                            <i class="bi bi-plus-circle"></i> Crear tarea
                        </h2>
                        <p class="mt-0.5 text-[12.5px] text-slate-300">
                            Define el usuario, la tarea y las horas correspondientes al periodo.
                        </p>
                    </div>
                    <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="px-6 py-5">
                    {{-- Errores del formulario, para que se vean dentro de la ventana --}}
                    @if($errors->any() && old('formulario') === 'nueva_asignacion')
                        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="usuario_id" class="{{ $claseLabel }}">Usuario</label>
                            <select name="usuario_id" id="usuario_id" class="{{ $claseInput }}" required>
                                <option value="">Seleccionar usuario</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" @selected(old('usuario_id') == $usuario->id)>
                                        {{ $usuario->nombre }} {{ $usuario->apellido ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="actividad_id" class="{{ $claseLabel }}">Actividad</label>
                            <select name="actividad_id" id="actividad_id" class="{{ $claseInput }}" required>
                                <option value="">Seleccionar actividad</option>
                                @foreach($tiposActividad as $tipo)
                                    @if($tipo->actividades->isNotEmpty())
                                        <optgroup label="{{ $tipo->nombre }}">
                                            @foreach($tipo->actividades as $actividad)
                                                <option value="{{ $actividad->id }}" @selected(old('actividad_id') == $actividad->id)>
                                                    {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="horas_programadas" class="{{ $claseLabel }}">Horas mensuales</label>
                            <input type="number"
                                   name="horas_programadas"
                                   id="horas_programadas"
                                   class="{{ $claseInput }}"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('horas_programadas') }}"
                                   placeholder="Ej. 160"
                                   required>
                        </div>

                        <div>
                            <label for="mes" class="{{ $claseLabel }}">Mes</label>
                            <select name="mes" id="mes" class="{{ $claseInput }}" required>
                                @foreach($meses as $numero => $nombreMes)
                                    <option value="{{ $numero }}" @selected(old('mes', now('America/Santiago')->month) == $numero)>
                                        {{ $nombreMes }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="anio" class="{{ $claseLabel }}">Año</label>
                            <input type="number"
                                   name="anio"
                                   id="anio"
                                   class="{{ $claseInput }}"
                                   min="2020"
                                   max="2100"
                                   value="{{ old('anio', now('America/Santiago')->year) }}"
                                   required>
                        </div>

                        <div>
                            <label for="fecha_limite" class="{{ $claseLabel }}">Fecha límite</label>
                            <input type="date"
                                   name="fecha_limite"
                                   id="fecha_limite"
                                   class="{{ $claseInput }}"
                                   value="{{ old('fecha_limite', now('America/Santiago')->endOfMonth()->format('Y-m-d')) }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                        <i class="bi bi-plus-circle"></i> Crear tarea
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- Modales del usuario: registrar las horas trabajadas en una tarea propia --}}
@if(!$esAdmin)
    @foreach($asignaciones as $asignacion)
        @php
            $pendientesTarea = max(0, (float) $asignacion->horas_programadas - (float) $asignacion->horas_ejecutadas);
        @endphp

        @if($pendientesTarea > 0)
            <div id="registrarHoras{{ $asignacion->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
                 class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
                <div class="das-modal-card w-full max-w-md overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
                    <form action="{{ route('asignacion-horas.registrar', $asignacion->id) }}" method="POST">
                        @csrf
                        {{-- Sirve para saber que los errores vienen de este formulario --}}
                        <input type="hidden" name="formulario" value="registrar_{{ $asignacion->id }}">

                        <div class="flex items-start justify-between gap-3 bg-slate-800 px-6 py-4">
                            <div>
                                <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                                    <i class="bi bi-stopwatch"></i> Registrar horas
                                </h2>
                                <p class="mt-0.5 text-[12.5px] text-slate-300">Anota las horas que trabajaste en esta tarea.</p>
                            </div>
                            <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div class="px-6 py-5">
                            {{-- Errores del formulario, para que se vean dentro de la ventana --}}
                            @if($errors->any() && old('formulario') === 'registrar_' . $asignacion->id)
                                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                                    <ul class="list-disc space-y-1 pl-4">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <p class="text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Tarea asignada</p>
                                <p class="mt-0.5 text-[13px] font-semibold text-slate-800">
                                    {{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}
                                </p>
                                <p class="font-mono-das mt-1 text-[12px] text-slate-500">
                                    {{ $meses[$asignacion->mes] ?? '' }} {{ $asignacion->anio }} ·
                                    {{ number_format((float) $asignacion->horas_ejecutadas, 2, ',', '.') }} de
                                    {{ number_format((float) $asignacion->horas_programadas, 2, ',', '.') }} h ·
                                    quedan {{ number_format($pendientesTarea, 2, ',', '.') }} h
                                </p>
                            </div>

                            <label for="horasRegistro{{ $asignacion->id }}" class="{{ $claseLabel }}">
                                <i class="bi bi-clock mr-1 text-teal-600"></i> Horas trabajadas
                            </label>
                            <input type="number"
                                   class="font-mono-das w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-center text-[13px] font-bold text-slate-800 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                                   id="horasRegistro{{ $asignacion->id }}"
                                   name="horas"
                                   value="{{ old('formulario') === 'registrar_' . $asignacion->id ? old('horas') : '' }}"
                                   min="0.5"
                                   max="{{ min(24, $pendientesTarea) }}"
                                   step="0.5"
                                   placeholder="Ej. 2"
                                   required>

                            <p class="mt-3 text-[12px] text-slate-500">
                                Las horas se suman a las ya ejecutadas. Puedes registrar de a 0,5 horas.
                            </p>
                        </div>

                        <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                            <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                                <i class="bi bi-check-lg"></i> Registrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach
@endif
@endsection

@push('scripts')
<script>
    function cambiarHoras(id, cambio) {
        const input = document.getElementById('horas' + id);

        if (!input) return;

        const actual = parseFloat(input.value) || 0;
        const minimo = parseFloat(input.min) || 0;
        const maximo = parseFloat(input.max) || 9999;

        const nueva = Math.min(
            maximo,
            Math.max(minimo, actual + cambio)
        );

        input.value = nueva;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    // Si al asignar una tarea hubo errores, se vuelve a abrir el formulario con los datos escritos
    @if($errors->any() && old('formulario') === 'nueva_asignacion')
        abrirModal('nuevaAsignacion');
    @endif

    // Si al editar una tarea hubo errores, se vuelve a abrir esa ventana con lo que se escribió
    @if($errors->any() && str_starts_with((string) old('formulario'), 'editar_'))
        abrirModal('editarTarea{{ (int) substr(old('formulario'), 7) }}');
    @endif

    // Si al registrar horas hubo errores, se vuelve a abrir esa ventana
    @if($errors->any() && str_starts_with((string) old('formulario'), 'registrar_'))
        abrirModal('registrarHoras{{ (int) substr(old('formulario'), 10) }}');
    @endif

    // Si se llegó desde "Mis consultas" con una tarea elegida, se abre su ventana directamente
    @if(!$errors->any() && ctype_digit((string) request('registrar')))
        abrirModal('registrarHoras{{ (int) request('registrar') }}');
    @endif
</script>
@endpush
