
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
@php
    $establecimientoFiltro = request('establecimiento', '');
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
            (int) $asignacion->mes !== (int) $mesFiltro
        ) {
            return false;
        }

        if (
            $anioFiltro !== '' &&
            (int) $asignacion->anio !== (int) $anioFiltro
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

            <form method="GET" action="{{ route('dashboard') }}" class="filter-card">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="establecimiento" class="form-label">Establecimiento</label>
                            <select name="establecimiento_id" id="establecimiento_id" class="form-select">
                                <option value="">Todos los establecimientos</option>

                                @foreach (($establecimientos ?? collect()) as $establecimiento)
                                    <option value="{{ $establecimiento->id }}"
                                        {{ request('establecimiento_id') == $establecimiento->id ? 'selected' : '' }}>
                                        {{ $establecimiento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                    </div>

                    <div class="col-md-3">
                        <label for="mes" class="form-label">Mes</label>
                        <select name="mes" id="mes" class="form-select">
                            <option value="">Todos los meses</option>
                            @foreach ($meses as $numero => $nombreMes)
                                <option value="{{ $numero }}"
                                    @selected((string) $mesFiltro === (string) $numero)>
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
                                <option value="{{ $anio }}"
                                    @selected((string) $anioFiltro === (string) $anio)>
                                    {{ $anio }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i>Filtrar
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>

            <div class="row g-3 mb-4">
                <div class="col-6 col-xl-3">
                    <div class="metric-card">
                        <div class="metric-label">Horas programadas</div>
                        <div class="metric-value">
                            {{ number_format($totalProgramadas, 1, ',', '.') }}
                            <small class="text-secondary fs-6">h</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="metric-card">
                        <div class="metric-label">Horas ejecutadas</div>
                        <div class="metric-value">
                            {{ number_format($totalEjecutadas, 1, ',', '.') }}
                            <small class="text-secondary fs-6">h</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="metric-card">
                        <div class="metric-label">Brecha de horas</div>
                        <div class="metric-value {{ $brechaGeneral < 0 ? 'text-danger' : ($brechaGeneral > 0 ? 'text-success' : '') }}">
                            {{ $brechaGeneral > 0 ? '+' : '' }}{{ number_format($brechaGeneral, 1, ',', '.') }}
                            <small class="text-secondary fs-6">h</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="metric-card">
                        <div class="metric-label">Cumplimiento global</div>
                        <div class="metric-value">
                            {{ number_format($porcentajeGeneral, 1, ',', '.') }}%
                        </div>
                    </div>
                </div>
            </div>

            
<section class="table-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="mb-1">Detalle de cumplimiento de horas</h5>
            <small class="text-secondary">
                {{ ($asignacionesHoras ?? collect())->count() }}
                {{ ($asignacionesHoras ?? collect())->count() === 1 ? 'asignación' : 'asignaciones' }}
            </small>
        </div>

        <div class="d-flex gap-2">
            @if (Route::has('dashboard.exportar.pdf'))
                <a href="{{ route('dashboard.exportar.pdf', request()->query()) }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
            @endif

            @if (Route::has('dashboard.exportar.excel'))
                <a href="{{ route('dashboard.exportar.excel', request()->query()) }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Acciones</th>
                    <th>Persona</th>
                    <th>Establecimiento</th>
                    <th>Período</th>
                    <th>Fecha límite</th>
                    <th>Horas programadas</th>
                    <th>Horas ejecutadas</th>
                    <th>Brecha</th>
                    <th>Cumplimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
    @forelse (($asignacionesHoras ?? collect()) as $asignacion)
        @php
            $programadas = (float) ($asignacion->horas_programadas ?? 0);
            $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);
            $brecha = $ejecutadas - $programadas;

            $porcentaje = $programadas > 0
                ? round(($ejecutadas / $programadas) * 100, 1)
                : 0;

            if ($porcentaje < 50) {
                $estado = 'Crítico';
                $claseEstado = 'status-critico';
                $claseBarra = 'bg-danger';
            } elseif ($porcentaje < 80) {
                $estado = 'En seguimiento';
                $claseEstado = 'status-seguimiento';
                $claseBarra = 'bg-warning';
            } else {
                $estado = 'Adecuado';
                $claseEstado = 'status-cumplido';
                $claseBarra = 'bg-success';
            }

            $persona = trim(
                ($asignacion->usuario?->nombre ?? '') . ' ' .
                ($asignacion->usuario?->apellido ?? '')
            );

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

        <tr>
            <td class="fw-semibold">
                {{ $persona !== '' ? $persona : ($asignacion->usuario?->usuario ?? 'Usuario no encontrado') }}
            </td>

            <td>
                {{ $asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
            </td>

            <td>
                {{ $meses[(int) $asignacion->mes] ?? 'Mes no válido' }}
                {{ $asignacion->anio }}
            </td>

            <td>
                {{ $asignacion->fecha_limite
                    ? $asignacion->fecha_limite->format('d/m/Y')
                    : 'Sin fecha' }}
            </td>

            <td class="fw-semibold text-primary">
                {{ number_format($programadas, 1, ',', '.') }} h
            </td>

            <td>
                {{ number_format($ejecutadas, 1, ',', '.') }} h
            </td>

            <td class="fw-semibold {{ $brecha < 0 ? 'text-danger' : ($brecha > 0 ? 'text-success' : '') }}">
                {{ $brecha > 0 ? '+' : '' }}{{ number_format($brecha, 1, ',', '.') }} h
            </td>

            <td>
                <div class="d-flex align-items-center gap-2">
                    <div class="progress flex-grow-1">
                        <div
                            class="progress-bar {{ $claseBarra }}"
                            role="progressbar"
                            style="width: {{ min(100, max(0, $porcentaje)) }}%"
                            aria-valuenow="{{ $porcentaje }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>
                    <span class="text-nowrap">
                        {{ number_format($porcentaje, 1, ',', '.') }}%
                    </span>
                </div>
            </td>

            <td>
                <span class="status {{ $claseEstado }}">
                    {{ $estado }}
                </span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="empty-state text-center py-4">
                <i class="bi bi-clock-history fs-3 d-block mb-2"></i>
                No hay horas asignadas para mostrar.
                <div class="mt-2">
                    <a href="{{ route('asignacion-horas.index') }}"
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>
                        Ir a Asignación de Horas
                    </a>
                </div>
            </td>
        </tr>
    @endforelse
</tbody>
        </table>
    </div>
</section>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

