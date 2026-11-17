@extends('layouts.app')

@php
    $filtrosExportacion = array_filter(
        request()->only(['establecimiento_id', 'mes', 'anio']),
        fn ($valor) => $valor !== null && $valor !== ''
    );
@endphp

@section('title', 'Monitoreo de Cumplimiento')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Horas programadas y ejecutadas por establecimiento.')

@section('actions')
    <a href="{{ route('dashboard.exportar.excel', $filtrosExportacion) }}"
       class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-emerald-700">
        <i class="bi bi-file-earmark-excel"></i> Exportar Excel
    </a>
    <a href="{{ route('dashboard.exportar.pdf', $filtrosExportacion) }}"
       class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-rose-700">
        <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
    </a>
@endsection

@section('content')
@php
    $umbralAmarillo = $umbrales['amarillo'] ?? 50;
    $umbralVerde = $umbrales['verde'] ?? 80;

    $totalProgramadas = $asignacionesHoras->sum('horas_programadas');
    $totalEjecutadas = $asignacionesHoras->sum('horas_ejecutadas');

    $establecimientoFiltro = request('establecimiento_id', '');
    $mesFiltro = request('mes', '');
    $anioFiltro = request('anio', '');

    $asignaciones = collect($asignacionesHoras ?? []);

    $asignacionesFiltradas = $asignaciones->filter(function ($asignacion) use (
        $establecimientoFiltro,
        $mesFiltro,
        $anioFiltro
    ) {
        $usuario = $asignacion->usuario;

        if (
            $establecimientoFiltro !== '' &&
            (string) ($usuario?->establecimiento_id ?? '') !== (string) $establecimientoFiltro
        ) {
            return false;
        }

        if (
            $mesFiltro !== '' &&
            (int) ($asignacion->mes ?? 0) !== (int) $mesFiltro
        ) {
            return false;
        }

        if (
            $anioFiltro !== '' &&
            (int) ($asignacion->anio ?? 0) !== (int) $anioFiltro
        ) {
            return false;
        }

        return true;
    })->values();

    $totalProgramadas = $asignacionesFiltradas->sum(
        fn ($asignacion) => (float) ($asignacion->horas_programadas ?? 0)
    );

    $totalEjecutadas = $asignacionesFiltradas->sum(
        fn ($asignacion) => (float) ($asignacion->horas_ejecutadas ?? 0)
    );

    $brechaGeneral = $totalProgramadas - $totalEjecutadas;

    $porcentajeGeneral = $totalProgramadas > 0
        ? round(($totalEjecutadas / $totalProgramadas) * 100, 1)
        : 0;

    $porcentajeCumplimiento = $porcentajeGeneral;

    if ($porcentajeCumplimiento < $umbralAmarillo) {
        $estadoSemaforo = 'rojo';
        $textoEstado = 'Crítico';
        $colorEstado = 'text-rose-600';
        $colorBarraEstado = 'bg-rose-500';
        $claseBadgeEstado = 'border-rose-200 bg-rose-50 text-rose-700';
    } elseif ($porcentajeCumplimiento < $umbralVerde) {
        $estadoSemaforo = 'naranja';
        $textoEstado = 'En progreso';
        $colorEstado = 'text-amber-600';
        $colorBarraEstado = 'bg-amber-400';
        $claseBadgeEstado = 'border-amber-200 bg-amber-50 text-amber-700';
    } else {
        $estadoSemaforo = 'verde';
        $textoEstado = 'Cumplimiento adecuado';
        $colorEstado = 'text-emerald-600';
        $colorBarraEstado = 'bg-emerald-500';
        $claseBadgeEstado = 'border-emerald-200 bg-emerald-50 text-emerald-700';
    }

    $aniosDisponibles = $asignaciones
        ->pluck('anio')
        ->filter()
        ->map(fn ($anio) => (int) $anio)
        ->unique()
        ->sortDesc()
        ->values();

    if ($aniosDisponibles->isEmpty()) {
        $aniosDisponibles = collect([now('America/Santiago')->year]);
    }

    $meses = [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    ];

    $profesionales = $usuarios->where('rol', 'Usuario');
    $totalProfesionales = $profesionales->count();

    $profesionalesConProgramacion = $asignacionesFiltradas
        ->filter(fn ($asignacion) => $asignacion->usuario?->rol === 'Usuario')
        ->pluck('usuario_id')
        ->unique()
        ->count();

    $totalEstablecimientos = $establecimientos->count();

    $establecimientosConDatos = $asignacionesFiltradas
        ->map(fn ($asignacion) => $asignacion->usuario?->establecimiento_id)
        ->filter()
        ->unique()
        ->count();

    $coberturaEstablecimientos = $totalEstablecimientos > 0
        ? round($establecimientosConDatos / $totalEstablecimientos * 100, 1)
        : 0;

    $coberturaProfesionales = $totalProfesionales > 0
        ? round($profesionalesConProgramacion / $totalProfesionales * 100, 1)
        : 0;

    $brechaTexto = ($brechaGeneral > 0 ? '+' : '') . number_format($brechaGeneral, 1, ',', '.') . ' h';
    $colorBrecha = $brechaGeneral > 0 ? 'text-rose-600' : ($brechaGeneral < 0 ? 'text-emerald-600' : 'text-slate-500');
    $brechaSignificado = $brechaGeneral > 0
        ? 'Horas programadas no ejecutadas'
        : ($brechaGeneral < 0 ? 'Horas ejecutadas sobre lo programado' : 'Sin diferencia en el período');

    $rankingEstablecimientos = $establecimientos
        ->map(function ($establecimiento) use ($asignacionesFiltradas, $umbralAmarillo, $umbralVerde) {
            $filas = $asignacionesFiltradas->filter(
                fn ($asignacion) => (string) ($asignacion->usuario?->establecimiento_id ?? '') === (string) $establecimiento->id
            );

            $programadas = $filas->sum(fn ($asignacion) => (float) ($asignacion->horas_programadas ?? 0));
            $ejecutadas = $filas->sum(fn ($asignacion) => (float) ($asignacion->horas_ejecutadas ?? 0));
            $porcentaje = $programadas > 0 ? round($ejecutadas / $programadas * 100, 1) : 0;

            if ($filas->isEmpty()) {
                $estado = 'Sin datos';
                $claseEstado = '';
            } elseif ($porcentaje < $umbralAmarillo) {
                $estado = 'Crítico';
                $claseEstado = 'border-rose-200 bg-rose-50 text-rose-700';
            } elseif ($porcentaje < $umbralVerde) {
                $estado = 'En seguimiento';
                $claseEstado = 'border-amber-200 bg-amber-50 text-amber-700';
            } else {
                $estado = 'Adecuado';
                $claseEstado = 'border-emerald-200 bg-emerald-50 text-emerald-700';
            }

            return (object) [
                'establecimiento' => $establecimiento,
                'profesionales' => $filas->pluck('usuario_id')->unique()->count(),
                'tareas' => $filas->count(),
                'programadas' => $programadas,
                'ejecutadas' => $ejecutadas,
                'brecha' => $programadas - $ejecutadas,
                'porcentaje' => $porcentaje,
                'tiene_datos' => $filas->isNotEmpty(),
                'estado' => $estado,
                'clase_estado' => $claseEstado,
            ];
        })
        ->sortBy([
            ['tiene_datos', 'desc'],
            ['porcentaje', 'asc'],
        ])
        ->values();

    if ($establecimientoFiltro !== '') {
        $rankingEstablecimientos = $rankingEstablecimientos
            ->filter(fn ($fila) => (string) $fila->establecimiento->id === (string) $establecimientoFiltro)
            ->values();
    }

    $textoEstablecimientosSinDatos = $establecimientoFiltro !== ''
        ? ($totalEstablecimientos - $establecimientosConDatos) . ' fuera del filtro actual'
        : ($totalEstablecimientos - $establecimientosConDatos) . ' sin programación en el período';

    $textoProfesionalesSinDatos = $establecimientoFiltro !== ''
        ? ($totalProfesionales - $profesionalesConProgramacion) . ' fuera del filtro actual'
        : ($totalProfesionales - $profesionalesConProgramacion) . ' sin programación en el período';

    $hoy = now('America/Santiago')->startOfDay();
    $diasAviso = \App\Services\MotorNotificaciones::diasAviso();
    $limiteAviso = $hoy->copy()->addDays($diasAviso);

    $brechasUrgentes = $asignacionesFiltradas
        ->filter(function ($asignacion) use ($umbralAmarillo) {
            $programadas = (float) ($asignacion->horas_programadas ?? 0);
            $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);

            return $programadas > 0
                && $ejecutadas < $programadas
                && ($ejecutadas / $programadas * 100) < $umbralAmarillo;
        })
        ->map(function ($asignacion) {
            $programadas = (float) ($asignacion->horas_programadas ?? 0);
            $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);

            return (object) [
                'asignacion' => $asignacion,
                'porcentaje' => $programadas > 0 ? round($ejecutadas / $programadas * 100, 1) : 0,
                'brecha' => $programadas - $ejecutadas,
            ];
        })
        ->sortBy('porcentaje')
        ->values();

    $brechasUrgentesTotal = $brechasUrgentes->count();
    $brechasUrgentes = $brechasUrgentes->take(5);

    $tareasPorVencer = $asignacionesFiltradas
        ->filter(function ($asignacion) use ($limiteAviso) {
            if (!$asignacion->fecha_limite) {
                return false;
            }

            $programadas = (float) ($asignacion->horas_programadas ?? 0);
            $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);

            if ($programadas > 0 && $ejecutadas >= $programadas) {
                return false;
            }

            $fecha = \Illuminate\Support\Carbon::parse(
                $asignacion->fecha_limite->toDateString(),
                'America/Santiago'
            )->startOfDay();

            return $fecha->lte($limiteAviso);
        })
        ->map(function ($asignacion) use ($hoy) {
            $fecha = \Illuminate\Support\Carbon::parse(
                $asignacion->fecha_limite->toDateString(),
                'America/Santiago'
            )->startOfDay();

            $dias = (int) $hoy->diffInDays($fecha, false);

            if ($dias < 0) {
                $faltan = abs($dias);
                $etiqueta = 'Vencida hace ' . $faltan . ($faltan === 1 ? ' día' : ' días');
                $clase = 'border-rose-200 bg-rose-50 text-rose-700';
            } elseif ($dias === 0) {
                $etiqueta = 'Vence hoy';
                $clase = 'border-rose-200 bg-rose-50 text-rose-700';
            } elseif ($dias === 1) {
                $etiqueta = 'Vence mañana';
                $clase = 'border-amber-200 bg-amber-50 text-amber-700';
            } else {
                $etiqueta = 'En ' . $dias . ' días';
                $clase = 'border-amber-200 bg-amber-50 text-amber-700';
            }

            return (object) [
                'asignacion' => $asignacion,
                'fecha' => $fecha,
                'dias' => $dias,
                'etiqueta' => $etiqueta,
                'clase' => $clase,
            ];
        })
        ->sortBy('dias')
        ->values();

    $tareasPorVencerTotal = $tareasPorVencer->count();
    $tareasPorVencer = $tareasPorVencer->take(5);

    // Filas del gráfico por establecimiento: mismo filtro y orden del ranking,
    // con el color del semáforo para cada barra.
    $filasGraficoEstablecimientos = $rankingEstablecimientos
        ->filter(fn ($fila) => $fila->tiene_datos)
        ->map(function ($fila) {
            $fila->etiqueta_corta = \Illuminate\Support\Str::limit($fila->establecimiento->nombre, 26, '…');

            $fila->estado_hex = match ($fila->estado) {
                'Crítico' => '#f43f5e',
                'En seguimiento' => '#f59e0b',
                'Adecuado' => '#10b981',
                default => '#cbd5e1',
            };

            return $fila;
        })
        ->values();

    // Ranking por profesional: mismo período filtrado, con el semáforo aplicado
    // a cada persona (MI4 exige la vista por establecimiento y por profesional).
    $rankingProfesionales = $asignacionesFiltradas
        ->filter(fn ($asignacion) => $asignacion->usuario?->rol === 'Usuario')
        ->groupBy('usuario_id')
        ->map(function ($filas) use ($umbralAmarillo, $umbralVerde) {
            $usuario = $filas->first()->usuario;
            $programadas = $filas->sum(fn ($asignacion) => (float) ($asignacion->horas_programadas ?? 0));
            $ejecutadas = $filas->sum(fn ($asignacion) => (float) ($asignacion->horas_ejecutadas ?? 0));
            $porcentaje = $programadas > 0 ? round($ejecutadas / $programadas * 100, 1) : 0;

            if ($porcentaje < $umbralAmarillo) {
                $estado = 'Crítico';
                $claseEstado = 'border-rose-200 bg-rose-50 text-rose-700';
            } elseif ($porcentaje < $umbralVerde) {
                $estado = 'En seguimiento';
                $claseEstado = 'border-amber-200 bg-amber-50 text-amber-700';
            } else {
                $estado = 'Adecuado';
                $claseEstado = 'border-emerald-200 bg-emerald-50 text-emerald-700';
            }

            return (object) [
                'usuario' => $usuario,
                'establecimiento' => $usuario?->establecimientoAsignado,
                'tareas' => $filas->count(),
                'programadas' => $programadas,
                'ejecutadas' => $ejecutadas,
                'brecha' => $programadas - $ejecutadas,
                'porcentaje' => $porcentaje,
                'estado' => $estado,
                'clase_estado' => $claseEstado,
            ];
        })
        ->sortBy('porcentaje')
        ->values();

    // Brecha de prestaciones: meta mensual declarada por profesional vs. prestaciones
    // realizadas. Las consultas no tienen período, por eso se informan como meta vigente.
    $consultasFiltradas = $consultas->filter(function ($consulta) use ($establecimientoFiltro) {
        return $establecimientoFiltro === ''
            || (string) ($consulta->usuario?->establecimiento_id ?? '') === (string) $establecimientoFiltro;
    });

    $metaPrestaciones = (int) $consultasFiltradas->sum('meta_mensual');
    $realizadasPrestaciones = (int) $consultasFiltradas->sum('realizadas');
    $brechaPrestaciones = max(0, $metaPrestaciones - $realizadasPrestaciones);
    $cumplimientoPrestaciones = $metaPrestaciones > 0
        ? round($realizadasPrestaciones / $metaPrestaciones * 100, 1)
        : 0;

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBadge = 'inline-flex shrink-0 items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase';
@endphp

<form method="GET" action="{{ route('dashboard') }}" class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,2fr)_minmax(0,1.4fr)_minmax(0,1fr)_auto] lg:items-end">
        <div>
            <label for="establecimiento_id" class="{{ $claseLabel }}">Establecimiento</label>
            <select name="establecimiento_id" id="establecimiento_id" class="{{ $claseInput }}">
                <option value="">Todos los establecimientos</option>
                @foreach ($establecimientos as $establecimiento)
                    <option value="{{ $establecimiento->id }}" @selected(request('establecimiento_id') == $establecimiento->id)>
                        {{ $establecimiento->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="mes" class="{{ $claseLabel }}">Mes</label>
            <select name="mes" id="mes" class="{{ $claseInput }}">
                <option value="">Todos los meses</option>
                @foreach ($meses as $numero => $nombreMes)
                    <option value="{{ $numero }}" @selected(request('mes') == $numero)>
                        {{ $nombreMes }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="anio" class="{{ $claseLabel }}">Año</label>
            <select name="anio" id="anio" class="{{ $claseInput }}">
                <option value="">Todos</option>
                @foreach ($aniosDisponibles as $anio)
                    <option value="{{ $anio }}" @selected(request('anio') == $anio)>
                        {{ $anio }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-slate-800 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-slate-900">
                <i class="bi bi-funnel"></i> Aplicar Filtros
            </button>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                Limpiar Filtros
            </a>
        </div>
    </div>
</form>

<div class="mb-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Establecimientos con datos</p>

                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="font-mono-das text-[28px] font-black leading-none text-slate-900">{{ $establecimientosConDatos }}</span>
                    <span class="text-[12px] text-slate-500">de {{ $totalEstablecimientos }}</span>
                </div>
            </div>

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-[20px] text-teal-600">
                <i class="bi bi-building"></i>
            </span>
        </div>

        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-teal-500" style="width: {{ min(100, $coberturaEstablecimientos) }}%;"></div>
        </div>

        <p class="mt-2 text-[12px] text-slate-500">{{ $textoEstablecimientosSinDatos }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Profesionales con programación</p>

                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="font-mono-das text-[28px] font-black leading-none text-slate-900">{{ $profesionalesConProgramacion }}</span>
                    <span class="text-[12px] text-slate-500">de {{ $totalProfesionales }}</span>
                </div>
            </div>

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-[20px] text-teal-600">
                <i class="bi bi-people"></i>
            </span>
        </div>

        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-teal-500" style="width: {{ min(100, $coberturaProfesionales) }}%;"></div>
        </div>

        <p class="mt-2 text-[12px] text-slate-500">{{ $textoProfesionalesSinDatos }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas programadas</p>

                <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                    {{ number_format($totalProgramadas, 1, ',', '.') }} h
                </span>
            </div>

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-[20px] text-teal-600">
                <i class="bi bi-clock-history"></i>
            </span>
        </div>

        <p class="mt-4 text-[12px] text-slate-500">
            Ejecutadas: <strong class="font-semibold text-slate-700">{{ number_format($totalEjecutadas, 1, ',', '.') }} h</strong>
        </p>

        <p class="mt-1 text-[12px] text-slate-500">
            Tareas del período: <strong class="font-semibold text-slate-700">{{ $asignacionesFiltradas->count() }}</strong>
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Brecha de horas</p>
                <p class="mt-1 text-[11.5px] text-slate-500">Programadas − ejecutadas</p>

                <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $colorBrecha }}">
                    {{ $brechaTexto }}
                </span>
            </div>

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-[20px] text-amber-600">
                <i class="bi bi-graph-down-arrow"></i>
            </span>
        </div>

        <p class="mt-3 text-[12px] text-slate-500">{{ $brechaSignificado }}</p>

        <p class="mt-1 text-[12px] text-slate-500">
            Cumplimiento general:
            <strong class="font-semibold {{ $colorEstado }}">
                {{ number_format($porcentajeGeneral, 1, ',', '.') }}%
            </strong>
        </p>
    </div>
</div>

<div class="mb-4 grid gap-4 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:col-span-2">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-graph-up-arrow text-teal-600"></i>
                    Evolución de los últimos 12 meses
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Horas programadas y ejecutadas por mes, con el cumplimiento como línea.
                </p>
            </div>

            <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                {{ count($serieDoceMeses) }} meses móviles
            </span>
        </div>

        <div class="px-4 pb-4 pt-3">
            @include('partials.grafico-serie', ['canvasId' => 'graficoEvolucion', 'serie' => $serieDoceMeses])
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-building text-indigo-500"></i>
                    Cumplimiento por establecimiento
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Porcentaje del período filtrado, coloreado según el semáforo.
                </p>
            </div>
        </div>

        <div class="px-4 pb-4 pt-3">
            @include('partials.grafico-establecimientos', ['canvasId' => 'graficoEstablecimientos', 'filas' => $filasGraficoEstablecimientos])

            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                    Crítico (&lt; {{ $umbralAmarillo }}%)
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                    En seguimiento
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    Adecuado (≥ {{ $umbralVerde }}%)
                </span>
            </div>
        </div>
    </div>
</div>

<div class="mb-4 grid gap-4 lg:grid-cols-3">
    <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-exclamation-triangle text-rose-500"></i>
                    Brechas urgentes
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Tareas bajo el umbral amarillo ({{ $umbralAmarillo }}%) en el período filtrado.
                </p>
            </div>

            <span class="{{ $claseBadge }} {{ $brechasUrgentesTotal > 0 ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                {{ $brechasUrgentesTotal }}
            </span>
        </div>

        <div class="flex-1 divide-y divide-slate-100 px-6">
            @forelse ($brechasUrgentes as $fila)
                <div class="flex items-start justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-[13px] font-semibold text-slate-800">
                            {{ $fila->asignacion->actividad?->nombre ?? 'Sin actividad' }}
                        </p>

                        <p class="truncate text-[12px] text-slate-500">
                            {{ trim(($fila->asignacion->usuario?->nombre ?? '') . ' ' . ($fila->asignacion->usuario?->apellido ?? '')) }}
                            · {{ $fila->asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                        </p>

                        <p class="text-[12px] text-slate-500">
                            {{ sprintf('%02d', $fila->asignacion->mes) }}/{{ $fila->asignacion->anio }} ·
                            Brecha:
                            <strong class="font-semibold text-rose-600">
                                {{ $fila->brecha > 0 ? '+' : '' }}{{ number_format($fila->brecha, 1, ',', '.') }} h
                            </strong>
                        </p>
                    </div>

                    <span class="{{ $claseBadge }} border-rose-200 bg-rose-50 text-rose-700">
                        {{ number_format($fila->porcentaje, 1, ',', '.') }}%
                    </span>
                </div>
            @empty
                <div class="py-8 text-center text-[13px] text-slate-500">
                    <i class="bi bi-check-circle mb-2 block text-[20px] text-emerald-500"></i>
                    No hay tareas bajo el umbral en el período.
                </div>
            @endforelse
        </div>

        <div class="border-t border-slate-100 px-6 py-3">
            <a href="{{ route('asignacion-horas.index') }}"
               class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teal-700 transition-colors hover:text-teal-800">
                Actualizar horas en Asignación de tareas
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-calendar-event text-amber-500"></i>
                    Tareas por vencer y vencidas
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Pendientes con fecha límite dentro de {{ $diasAviso }} días o ya vencidas.
                </p>
            </div>

            <span class="{{ $claseBadge }} {{ $tareasPorVencerTotal > 0 ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                {{ $tareasPorVencerTotal }}
            </span>
        </div>

        <div class="flex-1 divide-y divide-slate-100 px-6">
            @forelse ($tareasPorVencer as $fila)
                <div class="flex items-start justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-[13px] font-semibold text-slate-800">
                            {{ $fila->asignacion->actividad?->nombre ?? 'Sin actividad' }}
                        </p>

                        <p class="truncate text-[12px] text-slate-500">
                            {{ trim(($fila->asignacion->usuario?->nombre ?? '') . ' ' . ($fila->asignacion->usuario?->apellido ?? '')) }}
                            · {{ $fila->asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                        </p>

                        <p class="text-[12px] text-slate-500">
                            Límite: {{ $fila->fecha->format('d/m/Y') }} ·
                            {{ sprintf('%02d', $fila->asignacion->mes) }}/{{ $fila->asignacion->anio }}
                        </p>
                    </div>

                    <span class="{{ $claseBadge }} {{ $fila->clase }}">
                        {{ $fila->etiqueta }}
                    </span>
                </div>
            @empty
                <div class="py-8 text-center text-[13px] text-slate-500">
                    <i class="bi bi-check-circle mb-2 block text-[20px] text-emerald-500"></i>
                    No hay tareas pendientes con vencimiento próximo.
                </div>
            @endforelse
        </div>

        <div class="border-t border-slate-100 px-6 py-3">
            <a href="{{ route('asignacion-horas.index') }}"
               class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teal-700 transition-colors hover:text-teal-800">
                Revisar todas las tareas asignadas
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-clipboard-data text-indigo-500"></i>
                    Brecha de prestaciones
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Meta mensual declarada por profesional vs. prestaciones realizadas.
                </p>
            </div>

            <span class="{{ $claseBadge }} {{ $brechaPrestaciones > 0 ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                {{ number_format($brechaPrestaciones, 0, ',', '.') }}
            </span>
        </div>

        <div class="flex-1 space-y-4 px-6 py-5">
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">Meta mensual</p>
                    <p class="font-mono-das mt-1 text-[20px] font-black leading-none text-slate-900">
                        {{ number_format($metaPrestaciones, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">Realizadas</p>
                    <p class="font-mono-das mt-1 text-[20px] font-black leading-none text-emerald-600">
                        {{ number_format($realizadasPrestaciones, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between text-[12px] text-slate-500">
                    <span>Cumplimiento de prestaciones</span>
                    <span class="font-mono-das font-semibold text-slate-700">{{ number_format($cumplimientoPrestaciones, 1, ',', '.') }}%</span>
                </div>

                <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full {{ $cumplimientoPrestaciones < $umbralAmarillo ? 'bg-rose-500' : ($cumplimientoPrestaciones < $umbralVerde ? 'bg-amber-400' : 'bg-emerald-500') }}"
                         style="width: {{ min(100, max(0, $cumplimientoPrestaciones)) }}%;"></div>
                </div>

                <p class="mt-2 text-[12px] text-slate-500">
                    {{ $brechaPrestaciones > 0
                        ? 'Faltan ' . number_format($brechaPrestaciones, 0, ',', '.') . ' prestaciones para alcanzar la meta declarada.'
                        : 'La meta declarada ya fue alcanzada.' }}
                </p>
            </div>
        </div>

        <div class="border-t border-slate-100 px-6 py-3">
            <a href="{{ route('usuarios') }}"
               class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teal-700 transition-colors hover:text-teal-800">
                Administrar metas en Usuarios
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="mb-4 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-6 py-4">
        <h2 class="text-[15px] font-bold text-slate-900">Ranking por establecimiento</h2>
        <p class="mt-0.5 text-[12.5px] text-slate-500">
            Cumplimiento del período filtrado, ordenado de mayor a menor criticidad.
            La brecha se calcula como horas programadas − ejecutadas.
            Haz clic en un establecimiento para filtrar el detalle.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="whitespace-nowrap px-6 py-3 text-left">Establecimiento</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Profesionales</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Tareas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Horas programadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Horas ejecutadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Brecha</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Cumplimiento</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                @foreach ($rankingEstablecimientos as $fila)
                    @php
                        $colorFila = $fila->porcentaje < $umbralAmarillo
                            ? 'bg-rose-500'
                            : ($fila->porcentaje < $umbralVerde ? 'bg-amber-400' : 'bg-emerald-500');

                        $filtrosEstablecimiento = array_filter([
                            'establecimiento_id' => $fila->establecimiento->id,
                            'mes' => request('mes'),
                            'anio' => request('anio'),
                        ], fn ($valor) => $valor !== null && $valor !== '');
                    @endphp

                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <a href="{{ route('dashboard', $filtrosEstablecimiento) }}"
                               class="font-semibold text-slate-800 transition-colors hover:text-teal-700">
                                {{ $fila->establecimiento->nombre }}
                            </a>
                        </td>

                        <td class="px-6 py-4">{{ $fila->tiene_datos ? $fila->profesionales : '—' }}</td>
                        <td class="px-6 py-4">{{ $fila->tiene_datos ? $fila->tareas : '—' }}</td>

                        <td class="font-mono-das px-6 py-4">
                            {{ $fila->tiene_datos ? number_format($fila->programadas, 1, ',', '.') . ' h' : '—' }}
                        </td>

                        <td class="font-mono-das px-6 py-4">
                            {{ $fila->tiene_datos ? number_format($fila->ejecutadas, 1, ',', '.') . ' h' : '—' }}
                        </td>

                        <td class="font-mono-das px-6 py-4 {{ $fila->tiene_datos && $fila->brecha > 0 ? 'font-semibold text-rose-600' : '' }}">
                            {{ $fila->tiene_datos ? number_format($fila->brecha, 1, ',', '.') . ' h' : '—' }}
                        </td>

                        <td class="min-w-[140px] px-6 py-4">
                            @if ($fila->tiene_datos)
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $colorFila }}"
                                             style="width: {{ min(100, max(0, $fila->porcentaje)) }}%;"></div>
                                    </div>
                                    <span class="font-mono-das text-[11.5px] font-semibold text-slate-600">
                                        {{ number_format($fila->porcentaje, 1, ',', '.') }}%
                                    </span>
                                </div>
                            @else
                                <span class="text-[12px] text-slate-400">—</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if ($fila->tiene_datos)
                                <span class="{{ $claseBadge }} {{ $fila->clase_estado }}">{{ $fila->estado }}</span>
                            @else
                                <span class="text-[12px] text-slate-400">Sin datos</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mb-4 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-6 py-4">
        <h2 class="text-[15px] font-bold text-slate-900">Ranking por profesional</h2>
        <p class="mt-0.5 text-[12.5px] text-slate-500">
            Cumplimiento del período filtrado por persona, ordenado de mayor a menor criticidad.
            Muestra solo a los profesionales con programación en el período.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1000px] border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="whitespace-nowrap px-6 py-3 text-left">Profesional</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Establecimiento</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Tareas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Horas programadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Horas ejecutadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Brecha</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Cumplimiento</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                @forelse ($rankingProfesionales as $fila)
                    @php
                        $colorFila = $fila->porcentaje < $umbralAmarillo
                            ? 'bg-rose-500'
                            : ($fila->porcentaje < $umbralVerde ? 'bg-amber-400' : 'bg-emerald-500');
                    @endphp

                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-slate-800">
                                {{ trim(($fila->usuario?->nombre ?? '') . ' ' . ($fila->usuario?->apellido ?? '')) }}
                            </span>
                            @if ($fila->usuario?->profesion)
                                <span class="block text-[11.5px] text-slate-500">{{ $fila->usuario->profesion }}</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $fila->establecimiento?->nombre ?? 'Sin establecimiento' }}
                        </td>

                        <td class="px-6 py-4">{{ $fila->tareas }}</td>

                        <td class="font-mono-das px-6 py-4">{{ number_format($fila->programadas, 1, ',', '.') }} h</td>
                        <td class="font-mono-das px-6 py-4">{{ number_format($fila->ejecutadas, 1, ',', '.') }} h</td>

                        <td class="font-mono-das px-6 py-4 {{ $fila->brecha > 0 ? 'font-semibold text-rose-600' : '' }}">
                            {{ number_format($fila->brecha, 1, ',', '.') }} h
                        </td>

                        <td class="min-w-[140px] px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $colorFila }}"
                                         style="width: {{ min(100, max(0, $fila->porcentaje)) }}%;"></div>
                                </div>
                                <span class="font-mono-das text-[11.5px] font-semibold text-slate-600">
                                    {{ number_format($fila->porcentaje, 1, ',', '.') }}%
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="{{ $claseBadge }} {{ $fila->clase_estado }}">{{ $fila->estado }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-[13px] text-slate-500">
                            No hay profesionales con programación en el período filtrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-6 py-4">
        <h2 class="text-[15px] font-bold text-slate-900">Detalle de cumplimiento de horas</h2>
        <p class="mt-0.5 text-[12.5px] text-slate-500">
            {{ $asignacionesHoras->count() }}
            {{ $asignacionesHoras->count() === 1 ? 'asignación' : 'asignaciones' }}
        </p>
    </div>

    <div class="border-b border-slate-100 px-6 py-5">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
            {{-- SEMÁFORO --}}
            <div class="flex shrink-0 flex-row gap-2 rounded-xl bg-slate-900 p-3 sm:flex-col">
                <span class="h-4 w-4 rounded-full {{ $estadoSemaforo === 'rojo' ? 'bg-rose-500 ring-4 ring-rose-500/25' : 'bg-slate-700' }}"></span>
                <span class="h-4 w-4 rounded-full {{ $estadoSemaforo === 'naranja' ? 'bg-amber-400 ring-4 ring-amber-400/25' : 'bg-slate-700' }}"></span>
                <span class="h-4 w-4 rounded-full {{ $estadoSemaforo === 'verde' ? 'bg-emerald-500 ring-4 ring-emerald-500/25' : 'bg-slate-700' }}"></span>
            </div>

            {{-- INFORMACIÓN DEL CUMPLIMIENTO --}}
            <div class="min-w-0 flex-1">
                <p class="text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Cumplimiento general</p>

                <div class="mt-1 flex flex-wrap items-baseline gap-2">
                    <span class="font-mono-das text-[28px] font-black leading-none {{ $colorEstado }}">
                        {{ $porcentajeCumplimiento }}%
                    </span>

                    <span class="{{ $claseBadge }} {{ $claseBadgeEstado }}">
                        {{ $textoEstado }}
                    </span>
                </div>

                <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full {{ $colorBarraEstado }}"
                         style="width: {{ min(100, max(0, $porcentajeCumplimiento)) }}%;"></div>
                </div>

                <div class="mt-3 flex flex-wrap justify-between gap-2 text-[12px] text-slate-500">
                    <span>
                        Ejecutadas:
                        <strong class="font-mono-das font-semibold text-slate-700">{{ number_format($totalEjecutadas, 1, ',', '.') }} h</strong>
                    </span>

                    <span>
                        Programadas:
                        <strong class="font-mono-das font-semibold text-slate-700">{{ number_format($totalProgramadas, 1, ',', '.') }} h</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="px-6 py-4">
        <h3 class="text-[13.5px] font-bold text-slate-900">Usuarios con tareas asignadas</h3>
        <p class="mt-0.5 text-[12.5px] text-slate-500">Listado de usuarios, establecimientos y horas asignadas.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="whitespace-nowrap px-6 py-3 text-left">Usuario</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">RUT</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Establecimiento</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Tarea</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Período</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Horas programadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Horas ejecutadas</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @foreach ($usuariosConAsignaciones as $u)
                        @foreach ($u->asignacionesHoras as $asignacion)
                            @php
                                // Aplicar los filtros del dashboard
                                $establecimientoFiltro = request('establecimiento_id', '');
                                $mesFiltro = request('mes', '');
                                $anioFiltro = request('anio', '');

                                if (
                                    $establecimientoFiltro !== '' &&
                                    (string) ($u->establecimiento_id ?? '') !== (string) $establecimientoFiltro
                                ) {
                                    continue;
                                }

                                if (
                                    $mesFiltro !== '' &&
                                    (int) $asignacion->mes !== (int) $mesFiltro
                                ) {
                                    continue;
                                }

                                if (
                                    $anioFiltro !== '' &&
                                    (int) $asignacion->anio !== (int) $anioFiltro
                                ) {
                                    continue;
                                }

                                $programadas = (float) ($asignacion->horas_programadas ?? 0);
                                $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);

                                $porcentaje = $programadas > 0
                                    ? round(($ejecutadas / $programadas) * 100, 1)
                                    : 0;
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $u->nombre }} {{ $u->apellido }}</td>

                                <td class="font-mono-das px-6 py-4">{{ $u->rut }}</td>

                                <td class="px-6 py-4">
                                    {{ $u->establecimientoAsignado?->nombre ?? '—' }}
                                </td>

                                <td class="px-6 py-4">{{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}</td>

                                <td class="font-mono-das px-6 py-4">
                                    {{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}
                                </td>

                                <td class="font-mono-das px-6 py-4">{{ number_format($programadas, 1, ',', '.') }} h</td>

                                <td class="font-mono-das px-6 py-4">{{ number_format($ejecutadas, 1, ',', '.') }} h</td>

                                <td class="px-6 py-4">
                                    @if ($porcentaje >= $umbralVerde)
                                        <span class="{{ $claseBadge }} border-emerald-200 bg-emerald-50 text-emerald-700">Adecuado</span>
                                    @elseif ($porcentaje >= $umbralAmarillo)
                                        <span class="{{ $claseBadge }} border-amber-200 bg-amber-50 text-amber-700">En seguimiento</span>
                                    @else
                                        <span class="{{ $claseBadge }} border-rose-200 bg-rose-50 text-rose-700">Crítico</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
@endpush
