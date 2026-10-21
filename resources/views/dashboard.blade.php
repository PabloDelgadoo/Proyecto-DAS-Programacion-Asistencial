<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoreo de Cumplimiento - DAS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

    <nav class="navbar navbar-das">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">DAS</a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-secondary">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ Auth::user()->nombre ?? Auth::user()->usuario ?? Auth::user()->email ?? 'Usuario' }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="layout">
 <aside class="sidebar">
        <div class="sidebar-top">
            <div class="brand-das">
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#00bfa5" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <div>
                    DAS
                    <span class="subbrand">Programación</span>
                </div>
            </div>

            <a href="{{ route('dashboard') }}" class="sidebar-item">
                <i class="bi bi-house"></i> Panel Principal
            </a>

            <div class="sidebar-title">
                <span class="step-badge">01</span> Asignación
            </div>
            @if (Auth::user()?->rol === 'Administrador')
            <a href="{{ route('dashboard') }}" class="active">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>


                <a href="{{ route('usuarios') }}">
                    <i class="bi bi-people me-2"></i>Usuarios
                </a>

                <a href="{{ url('/roles') }}">
                    <i class="bi bi-shield-lock me-2"></i>Roles
                </a>

                <a href="{{ url('/bitacora') }}">
                    <i class="bi bi-journal-text me-2"></i>Bitácora
                </a>
                    <a href="{{ url('/asignacion-horas') }}">
                    <i class="bi bi-journal-text me-2"></i>Asignación de Horas
                </a>
                
            @endif
            @if (Auth::user()?->rol === 'Usuario')
            <a href="/mis-consultas">
                <i class="bi  me-2"></i>Mis consultas
            </a>
            @endif
 <div class="sidebar-bottom">
        <a href="{{ route('perfil') }}">
            <i class="bi bi-person-circle me-2"></i>
            Mi perfil
        </a>
    </div>
        </div>
    </aside>
            @if (Auth::user()?->rol === 'Administrador')
        <main class="main-content">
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
 $totalProgramadas = $asignacionesHoras->sum('horas_programadas');
    $totalEjecutadas = $asignacionesHoras->sum('horas_ejecutadas');

    $porcentajeCumplimiento = $totalProgramadas > 0
        ? round(($totalEjecutadas / $totalProgramadas) * 100)
        : 0;

    if ($porcentajeCumplimiento < 50) {
        $estadoSemaforo = 'rojo';
        $textoEstado = 'Crítico';
        $colorEstado = '#dc3545';
    } elseif ($porcentajeCumplimiento < 80) {
        $estadoSemaforo = 'naranja';
        $textoEstado = 'En progreso';
        $colorEstado = '#fd7e14';
    } else {
        $estadoSemaforo = 'verde';
        $textoEstado = 'Cumplimiento adecuado';
        $colorEstado = '#198754';
    }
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

                // No mostrar registros sin nombre de tarea
                if (empty(trim($asignacion->nombre ?? ''))) {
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

                <td>{{ $asignacion->nombre }}</td>

                <td>
                    {{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}
                </td>

                <td>{{ number_format($programadas, 1, ',', '.') }} h</td>

@php
    $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);
@endphp

<td>{{ number_format($ejecutadas, 1, ',', '.') }} h</td>

                <td>
                    @if ($porcentaje >= 80)
                        <span class="badge bg-success">Adecuado</span>
                    @elseif ($porcentaje >= 50)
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
            @endif
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
