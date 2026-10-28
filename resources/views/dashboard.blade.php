<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoreo de Cumplimiento - DAS</title>

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <style>
        
        body {
            margin: 0;
            background: #f6f8fa;
            font-family: Arial, sans-serif;
            color: #263746;
            font-size: 14px;
        }

        .navbar-das {
            background: #fff;
            border-bottom: 1px solid #e3e9ef;
            padding: 10px 22px;
        }

        .navbar-das .navbar-brand {
            color: #168ac4;
            font-size: 21px;
            font-weight: 700;
        }

        .layout {
            display: flex;
            min-height: calc(100vh - 56px);
        }

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 220px;
    height: 100vh;
    box-sizing: border-box;
    
    /* Configuración Flex para mandar el perfil al fondo */
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* Distribuye arriba y abajo */

    background: #0f172a;
    border-right: 1px solid #1e293b;
    padding: 20px 12px;
}

/* Contenedor del menú para que tenga scroll propio si es muy largo */
.sidebar-top {
    flex-grow: 1;
    overflow-y: auto;
}

/* Sección inferior fija abajo */
.sidebar-bottom {
    margin-top: auto; /* Empuja todo este bloque hacia abajo */
    padding-top: 14px;
    border-top: 1px solid #1e293b; /* Línea divisoria tenue */
}

/* Estilos de los enlaces */
.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    margin-bottom: 4px;
    border-radius: 6px;
    color: #94a3b8;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.2s ease;
}

.sidebar a:hover {
    background: #1e293b;
    color: #f1f5f9;
}

.sidebar a.active {
    background: #1e293b;
    color: #00bfa5;
    border-left: 3px solid #00bfa5;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    font-weight: 600;
}


.main-content {
    margin-left: 220px;
    min-height: 100vh;
    padding: 24px;
}

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 24px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .page-subtitle {
            color: #778693;
            margin-bottom: 20px;
        }

        .filter-card,
        .table-card,
        .metric-card {
            background: #fff;
            border: 1px solid #e3e9ef;
            border-radius: 8px;
        }

        .filter-card {
            padding: 16px;
            margin-bottom: 18px;
        }

        .filter-card label {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .export-card {
            background: #fff;
            border: 1px solid #e3e9ef;
            border-left: 4px solid #168ac4;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 18px;
        }

        .export-card h6 {
            font-size: 15px;
            color: #263746;
        }

        .export-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #e8f4fb;
            color: #168ac4;
            font-size: 20px;
        }

        .export-card .btn {
            font-weight: 600;
            padding: 8px 18px;
        }

        .form-select,
        .btn {
            font-size: 13px;
        }

        .metric-card {
            padding: 16px;
            height: 100%;
        }

        .metric-label {
            color: #6f7f8b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .metric-value {
            color: #263746;
            font-size: 25px;
            font-weight: 700;
        }

        .table-card {
            padding: 18px;
            margin-bottom: 20px;
        }

        .table-card h5 {
            font-size: 16px;
            font-weight: 700;
        }

        .table thead th {
            background: #f0f6fa;
            color: #526675;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            padding: 12px 10px;
        }

        .table tbody td {
            padding: 12px 10px;
            vertical-align: middle;
            font-size: 13px;
        }

        .progress {
            height: 6px;
            min-width: 65px;
            background: #e8edf1;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .min-w-0 {
            min-width: 0;
        }

        .status-critico {
            background: #fdecec;
            color: #b42318;
        }

        .status-seguimiento {
            background: #fff4dc;
            color: #946200;
        }

        .status-cumplido {
            background: #e4f5eb;
            color: #187545;
        }

        .empty-state {
            color: #758794;
            text-align: center;
            padding: 35px 10px !important;
        }

        @media (max-width: 768px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e3e9ef;
            }

            .main-content {
                padding: 16px;
            }

            .page-title {
                font-size: 21px;
            }
            .menu-perfil {
             margin-top: auto;
            display: block;
            }
        }
    </style>
    @include('partials.das-estilos')
</head>
<body>

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

        <main class="ds-main main-content">
            <div class="mb-3">
                <h1 class="page-title">Monitoreo de Cumplimiento</h1>
                <p class="page-subtitle mb-0">
                    Horas programadas y ejecutadas por establecimiento.
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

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

    $brechaGeneral = $totalEjecutadas - $totalProgramadas;

    $porcentajeGeneral = $totalProgramadas > 0
        ? round(($totalEjecutadas / $totalProgramadas) * 100, 1)
        : 0;

    $porcentajeCumplimiento = $porcentajeGeneral;

    if ($porcentajeCumplimiento < $umbralAmarillo) {
        $estadoSemaforo = 'rojo';
        $textoEstado = 'Crítico';
        $colorEstado = '#dc3545';
    } elseif ($porcentajeCumplimiento < $umbralVerde) {
        $estadoSemaforo = 'naranja';
        $textoEstado = 'En progreso';
        $colorEstado = '#fd7e14';
    } else {
        $estadoSemaforo = 'verde';
        $textoEstado = 'Cumplimiento adecuado';
        $colorEstado = '#198754';
    }

    $aniosDisponibles = $asignaciones
        ->pluck('anio')
        ->filter()
        ->map(fn ($anio) => (int) $anio)
        ->unique()
        ->sortDesc()
        ->values();

    if ($aniosDisponibles->isEmpty()) {
        $aniosDisponibles = collect([now()->year]);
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
    $colorBrecha = $brechaGeneral < 0 ? '#dc3545' : ($brechaGeneral > 0 ? '#198754' : '#6c757d');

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
                $claseEstado = 'status-critico';
            } elseif ($porcentaje < $umbralVerde) {
                $estado = 'En seguimiento';
                $claseEstado = 'status-seguimiento';
            } else {
                $estado = 'Adecuado';
                $claseEstado = 'status-cumplido';
            }

            return (object) [
                'establecimiento' => $establecimiento,
                'profesionales' => $filas->pluck('usuario_id')->unique()->count(),
                'tareas' => $filas->count(),
                'programadas' => $programadas,
                'ejecutadas' => $ejecutadas,
                'brecha' => $ejecutadas - $programadas,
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
                'brecha' => $ejecutadas - $programadas,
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
                $clase = 'status-critico';
            } elseif ($dias === 0) {
                $etiqueta = 'Vence hoy';
                $clase = 'status-critico';
            } elseif ($dias === 1) {
                $etiqueta = 'Vence mañana';
                $clase = 'status-seguimiento';
            } else {
                $etiqueta = 'En ' . $dias . ' días';
                $clase = 'status-seguimiento';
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
@endphp

<form method="GET" action="{{ route('dashboard') }}" class="filter-card">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="establecimiento_id" class="form-label">Establecimiento</label>
            <select name="establecimiento_id" id="establecimiento_id" class="form-select">
                <option value="">Todos los establecimientos</option>
                @foreach ($establecimientos as $establecimiento)
                    <option value="{{ $establecimiento->id }}" @selected(request('establecimiento_id') == $establecimiento->id)>
                        {{ $establecimiento->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label for="mes" class="form-label">Mes</label>
            <select name="mes" id="mes" class="form-select">
                <option value="">Todos los meses</option>
                @foreach ([1=>'Enero', 2=>'Febrero', 3=>'Marzo', 4=>'Abril', 5=>'Mayo', 6=>'Junio', 7=>'Julio', 8=>'Agosto', 9=>'Septiembre', 10=>'Octubre', 11=>'Noviembre', 12=>'Diciembre'] as $numero => $nombreMes)
                    <option value="{{ $numero }}" @selected(request('mes') == $numero)>
                        {{ $nombreMes }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label for="anio" class="form-label">Año</label>
            <select name="anio" id="anio" class="form-select">
                <option value="">Todos</option>
                @foreach ($aniosDisponibles as $anio)
                    <option value="{{ $anio }}" @selected(request('anio') == $anio)>
                        {{ $anio }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel me-1"></i>Filtrar
            </button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </div>
</form>

@php
    $filtrosExportacion = array_filter(
        request()->only(['establecimiento_id', 'mes', 'anio']),
        fn ($valor) => $valor !== null && $valor !== ''
    );
@endphp

<div class="export-card">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="export-icon">
                <i class="bi bi-download"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Exportar reporte</h6>
                <small class="text-secondary">
                    Descarga el detalle de la tabla con los filtros aplicados.
                </small>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.exportar.excel', $filtrosExportacion) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-2"></i>Exportar Excel
            </a>
            <a href="{{ route('dashboard.exportar.pdf', $filtrosExportacion) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-2"></i>Exportar PDF
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="metric-card h-100">
            <div class="metric-label">
                <i class="bi bi-building me-1 text-primary"></i>
                Establecimientos con datos
            </div>

            <div class="d-flex align-items-baseline gap-1">
                <span class="metric-value">{{ $establecimientosConDatos }}</span>
                <span class="text-secondary small">de {{ $totalEstablecimientos }}</span>
            </div>

            <div class="progress mt-3">
                <div class="progress-bar" role="progressbar"
                     style="width: {{ min(100, $coberturaEstablecimientos) }}%; background: #168ac4;"
                     aria-valuenow="{{ $coberturaEstablecimientos }}"
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>

            <small class="text-secondary">
                {{ $textoEstablecimientosSinDatos }}
            </small>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="metric-card h-100">
            <div class="metric-label">
                <i class="bi bi-people me-1 text-primary"></i>
                Profesionales con programación
            </div>

            <div class="d-flex align-items-baseline gap-1">
                <span class="metric-value">{{ $profesionalesConProgramacion }}</span>
                <span class="text-secondary small">de {{ $totalProfesionales }}</span>
            </div>

            <div class="progress mt-3">
                <div class="progress-bar" role="progressbar"
                     style="width: {{ min(100, $coberturaProfesionales) }}%; background: #168ac4;"
                     aria-valuenow="{{ $coberturaProfesionales }}"
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>

            <small class="text-secondary">
                {{ $textoProfesionalesSinDatos }}
            </small>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="metric-card h-100">
            <div class="metric-label">
                <i class="bi bi-clock-history me-1 text-primary"></i>
                Horas programadas
            </div>

            <span class="metric-value">{{ number_format($totalProgramadas, 1, ',', '.') }} h</span>

            <small class="text-secondary d-block mt-3">
                Ejecutadas:
                <strong>{{ number_format($totalEjecutadas, 1, ',', '.') }} h</strong>
            </small>

            <small class="text-secondary d-block">
                Tareas del período: <strong>{{ $asignacionesFiltradas->count() }}</strong>
            </small>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="metric-card h-100">
            <div class="metric-label">
                <i class="bi bi-graph-down-arrow me-1 text-primary"></i>
                Brecha de horas
            </div>

            <span class="metric-value" style="color: {{ $colorBrecha }};">
                {{ $brechaTexto }}
            </span>

            <small class="text-secondary d-block mt-3">
                Cumplimiento general:
                <strong style="color: {{ $colorEstado }};">
                    {{ number_format($porcentajeGeneral, 1, ',', '.') }}%
                </strong>
            </small>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 px-4 pt-4 d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-exclamation-triangle me-2 text-danger"></i>
                        Brechas urgentes
                    </h5>
                    <p class="text-muted small mb-0">
                        Tareas bajo el umbral amarillo ({{ $umbralAmarillo }}%) en el período filtrado.
                    </p>
                </div>

                <span class="badge rounded-pill {{ $brechasUrgentesTotal > 0 ? 'bg-danger' : 'bg-success' }}">
                    {{ $brechasUrgentesTotal }}
                </span>
            </div>

            <div class="card-body px-4 pb-2">
                @forelse ($brechasUrgentes as $fila)
                    <div class="d-flex justify-content-between align-items-start gap-3 py-3 {{ $loop->last ? '' : 'border-bottom' }}">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">
                                {{ $fila->asignacion->actividad?->nombre ?? 'Sin actividad' }}
                            </div>

                            <small class="text-secondary d-block text-truncate">
                                {{ trim(($fila->asignacion->usuario?->nombre ?? '') . ' ' . ($fila->asignacion->usuario?->apellido ?? '')) }}
                                · {{ $fila->asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                            </small>

                            <small class="text-secondary d-block">
                                {{ sprintf('%02d', $fila->asignacion->mes) }}/{{ $fila->asignacion->anio }} ·
                                Brecha:
                                <strong class="text-danger">
                                    {{ number_format($fila->brecha, 1, ',', '.') }} h
                                </strong>
                            </small>
                        </div>

                        <span class="status status-critico">
                            {{ number_format($fila->porcentaje, 1, ',', '.') }}%
                        </span>
                    </div>
                @empty
                    <div class="text-center text-secondary py-4">
                        <i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i>
                        No hay tareas bajo el umbral en el período.
                    </div>
                @endforelse
            </div>

            <div class="card-footer bg-white border-0 px-4 pb-3">
                <a href="{{ route('asignacion-horas.index') }}" class="small text-decoration-none">
                    Actualizar horas en Asignación de tareas
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 px-4 pt-4 d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-calendar-event me-2 text-warning"></i>
                        Tareas por vencer y vencidas
                    </h5>
                    <p class="text-muted small mb-0">
                        Pendientes con fecha límite dentro de {{ $diasAviso }} días o ya vencidas.
                    </p>
                </div>

                <span class="badge rounded-pill {{ $tareasPorVencerTotal > 0 ? 'bg-warning text-dark' : 'bg-success' }}">
                    {{ $tareasPorVencerTotal }}
                </span>
            </div>

            <div class="card-body px-4 pb-2">
                @forelse ($tareasPorVencer as $fila)
                    <div class="d-flex justify-content-between align-items-start gap-3 py-3 {{ $loop->last ? '' : 'border-bottom' }}">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">
                                {{ $fila->asignacion->actividad?->nombre ?? 'Sin actividad' }}
                            </div>

                            <small class="text-secondary d-block text-truncate">
                                {{ trim(($fila->asignacion->usuario?->nombre ?? '') . ' ' . ($fila->asignacion->usuario?->apellido ?? '')) }}
                                · {{ $fila->asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                            </small>

                            <small class="text-secondary d-block">
                                Límite: {{ $fila->fecha->format('d/m/Y') }} ·
                                {{ sprintf('%02d', $fila->asignacion->mes) }}/{{ $fila->asignacion->anio }}
                            </small>
                        </div>

                        <span class="status {{ $fila->clase }}">
                            {{ $fila->etiqueta }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-secondary py-4">
                        <i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i>
                        No hay tareas pendientes con vencimiento próximo.
                    </div>
                @endforelse
            </div>

            <div class="card-footer bg-white border-0 px-4 pb-3">
                <a href="{{ route('asignacion-horas.index') }}" class="small text-decoration-none">
                    Revisar todas las tareas asignadas
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 px-4 pt-4">
        <h5 class="fw-bold mb-1">Ranking por establecimiento</h5>
        <p class="text-muted small mb-3">
            Cumplimiento del período filtrado, ordenado de mayor a menor criticidad.
            Haz clic en un establecimiento para filtrar el detalle.
        </p>
    </div>

    <div class="card-body px-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Establecimiento</th>
                        <th>Profesionales</th>
                        <th>Tareas</th>
                        <th>Horas programadas</th>
                        <th>Horas ejecutadas</th>
                        <th>Brecha</th>
                        <th>Cumplimiento</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($rankingEstablecimientos as $fila)
                        @php
                            $colorFila = $fila->porcentaje < $umbralAmarillo
                                ? '#dc3545'
                                : ($fila->porcentaje < $umbralVerde ? '#fd7e14' : '#198754');

                            $filtrosEstablecimiento = array_filter([
                                'establecimiento_id' => $fila->establecimiento->id,
                                'mes' => request('mes'),
                                'anio' => request('anio'),
                            ], fn ($valor) => $valor !== null && $valor !== '');
                        @endphp

                        <tr>
                            <td>
                                <a href="{{ route('dashboard', $filtrosEstablecimiento) }}"
                                   class="fw-semibold text-decoration-none">
                                    {{ $fila->establecimiento->nombre }}
                                </a>
                            </td>

                            <td>{{ $fila->tiene_datos ? $fila->profesionales : '—' }}</td>
                            <td>{{ $fila->tiene_datos ? $fila->tareas : '—' }}</td>

                            <td>
                                {{ $fila->tiene_datos ? number_format($fila->programadas, 1, ',', '.') . ' h' : '—' }}
                            </td>

                            <td>
                                {{ $fila->tiene_datos ? number_format($fila->ejecutadas, 1, ',', '.') . ' h' : '—' }}
                            </td>

                            <td class="{{ $fila->tiene_datos && $fila->brecha < 0 ? 'text-danger fw-semibold' : '' }}">
                                {{ $fila->tiene_datos ? number_format($fila->brecha, 1, ',', '.') . ' h' : '—' }}
                            </td>

                            <td style="min-width: 130px;">
                                @if ($fila->tiene_datos)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1">
                                            <div class="progress-bar" role="progressbar"
                                                 style="width: {{ min(100, max(0, $fila->porcentaje)) }}%; background: {{ $colorFila }};"
                                                 aria-valuenow="{{ $fila->porcentaje }}"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100"></div>
                                        </div>
                                        <small class="fw-semibold">
                                            {{ number_format($fila->porcentaje, 1, ',', '.') }}%
                                        </small>
                                    </div>
                                @else
                                    <small class="text-secondary">—</small>
                                @endif
                            </td>

                            <td>
                                @if ($fila->tiene_datos)
                                    <span class="status {{ $fila->clase_estado }}">{{ $fila->estado }}</span>
                                @else
                                    <span class="text-secondary small">Sin datos</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Contador y Tabla -->
<section class="table-card">
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h5 class="mb-1">Detalle de cumplimiento de horas</h5>
        <small class="text-secondary">
            {{ $asignacionesHoras->count() }}
            {{ $asignacionesHoras->count() === 1 ? 'asignación' : 'asignaciones' }}
        </small>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center g-4">

            {{-- SEMÁFORO --}}
            <div class="col-auto">
                <div class="semaforo">
                    <span class="luz roja {{ $estadoSemaforo === 'rojo' ? 'encendida' : '' }}"></span>
                    <span class="luz naranja {{ $estadoSemaforo === 'naranja' ? 'encendida' : '' }}"></span>
                    <span class="luz verde {{ $estadoSemaforo === 'verde' ? 'encendida' : '' }}"></span>
                </div>
            </div>

            {{-- INFORMACIÓN DEL CUMPLIMIENTO --}}
            <div class="col">
                <small class="text-secondary">Cumplimiento general</small>

                <div class="d-flex align-items-baseline flex-wrap gap-2">
                    <h2 class="fw-bold mb-1" style="color: {{ $colorEstado }};">
                        {{ $porcentajeCumplimiento }}%
                    </h2>

                    <span class="badge rounded-pill"
                          style="background: {{ $colorEstado }};">
                        {{ $textoEstado }}
                    </span>
                </div>

                <div class="progress mt-2" style="height: 10px;">
                    <div
                        class="progress-bar"
                        role="progressbar"
                        style="width: {{ min(100, max(0, $porcentajeCumplimiento)) }}%; background: {{ $colorEstado }};"
                        aria-valuenow="{{ $porcentajeCumplimiento }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-2 mt-3">
                    <small class="text-secondary">
                        Ejecutadas:
                        <strong>{{ number_format($totalEjecutadas, 1, ',', '.') }} h</strong>
                    </small>

                    <small class="text-secondary">
                        Programadas:
                        <strong>{{ number_format($totalProgramadas, 1, ',', '.') }} h</strong>
                    </small>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 px-4 pt-4">
        <h5 class="fw-bold mb-1">Usuarios con tareas asignadas</h5>
        <p class="text-muted small mb-3">
            Listado de usuarios, establecimientos y horas asignadas.
        </p>
    </div>

    <div class="card-body px-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Usuario</th>
                        <th>RUT</th>
                        <th>Establecimiento</th>
                        <th>Tarea</th>
                        <th>Período</th>
                        <th>Horas programadas</th>
                        <th>Horas ejecutadas</th>
                        <th>Estado</th>
                    </tr>
                </thead>

<tbody>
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

            <tr>
                <td>{{ $u->nombre }} {{ $u->apellido }}</td>

                <td>{{ $u->rut }}</td>

                <td>
                    {{ $u->establecimientoAsignado?->nombre ?? '' }}
                </td>

                <td>{{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}</td>

                <td>
                    {{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}
                </td>

                <td>{{ number_format($programadas, 1, ',', '.') }} h</td>

@php
    $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);
@endphp

<td>{{ number_format($ejecutadas, 1, ',', '.') }} h</td>

                <td>
                    @if ($porcentaje >= $umbralVerde)
                        <span class="badge bg-success">Adecuado</span>
                    @elseif ($porcentaje >= $umbralAmarillo)
                        <span class="badge bg-warning text-dark">En seguimiento</span>
                    @else
                        <span class="badge bg-danger">Crítico</span>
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
</section>
        </main>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
