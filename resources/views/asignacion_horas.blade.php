
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignación de Horas - DAS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @include('partials.das-estilos')

    <style>
        :root {
            --das-azul: #168ac4;
            --das-azul-hover: #0875a9;
            --das-celeste: #e8f5fc;
            --das-fondo: #f4f8fc;
            --das-texto: #263746;
            --das-secundario: #718394;
            --das-borde: #dce7ef;
            --das-sidebar: #0f172a;
            --das-sidebar-hover: #1e293b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--das-fondo);
            color: var(--das-texto);
            font-family: Arial, sans-serif;
        }

        /* Barra lateral */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1030;
            width: 220px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 20px 12px;
            overflow: hidden;
            background: var(--das-sidebar);
            border-right: 1px solid var(--das-sidebar-hover);
        }

        .sidebar .brand-das {
            display: block;
            padding: 8px 12px 24px;
            color: #fff;
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
        }

        .sidebar-title {
            margin: 0 12px 12px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .sidebar-top {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
        }

        .sidebar a:not(.brand-das) {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            margin-bottom: 5px;
            border-radius: 6px;
            color: #cbd5e1;
            font-size: 13px;
            text-decoration: none;
            transition: background .2s, color .2s;
        }

        .sidebar a:not(.brand-das):hover {
            background: var(--das-sidebar-hover);
            color: #fff;
        }

        .sidebar a.active {
            background: var(--das-sidebar-hover);
            color: #7dd3fc;
            border-left: 3px solid var(--das-azul);
            border-radius: 0 6px 6px 0;
        }

        .sidebar-bottom {
            flex-shrink: 0;
            padding-top: 12px;
            margin-top: 12px;
            border-top: 1px solid #334155;
        }

        .sidebar-bottom a {
            margin-bottom: 0 !important;
        }

        /* Barra superior y contenido */
        .navbar-das {
            position: relative;
            z-index: 1020;
            width: calc(100% - 220px);
            margin-left: 220px;
        }

        .layout-das {
            min-height: calc(100vh - 70px);
            margin-left: 220px;
        }

        .content-das {
            width: 100%;
            min-width: 0;
            padding: 28px;
        }

        .page-title {
            margin-bottom: 5px;
            font-size: 26px;
            font-weight: 700;
        }

        .page-subtitle {
            margin-bottom: 25px;
            color: var(--das-secundario);
            font-size: 14px;
        }

        /* Botones */
        .btn-das {
            color: #fff;
            background: var(--das-azul);
            border: 1px solid var(--das-azul);
        }

        .btn-das:hover {
            color: #fff;
            background: var(--das-azul-hover);
            border-color: var(--das-azul-hover);
        }

        .btn-light-das {
            color: var(--das-azul-hover);
            background: var(--das-celeste);
            border: 1px solid #d3ebf8;
        }

        .btn-light-das:hover {
            color: #075f88;
            background: #d5edf9;
        }

        .btn-outline-das {
            color: var(--das-azul-hover);
            border: 1px solid #b9dbea;
            background: #fff;
        }

        .btn-outline-das:hover {
            color: #075f88;
            background: var(--das-celeste);
        }

        /* Tarjetas y formularios */
        .card {
            border: 1px solid var(--das-borde) !important;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(38, 55, 70, .04) !important;
        }

        .card-header {
            background: #fff !important;
            border-bottom: 1px solid var(--das-borde);
            border-radius: 12px 12px 0 0 !important;
            padding: 17px 22px;
        }

        .card-body {
            padding: 22px;
        }

        .section-icon {
            color: var(--das-azul);
        }

        .form-label {
            margin-bottom: 7px;
            color: #405666;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            min-height: 40px;
            color: var(--das-texto);
            border: 1px solid #d5e1e9;
            border-radius: 7px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #80c7e8;
            box-shadow: 0 0 0 .2rem rgba(22, 138, 196, .12);
        }

        /* Tabla */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
            font-size: 13px;
        }

        .table thead th {
            padding: 14px 16px;
            color: #375467;
            background: #eaf5fb;
            border-bottom: 1px solid var(--das-borde);
            font-weight: 700;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 16px;
            border-color: #edf2f6;
        }

        .table tbody tr:hover td {
            background: #f8fcff;
        }

        .periodo {
            color: #375467;
            font-weight: 600;
            white-space: nowrap;
        }

        .horas {
            white-space: nowrap;
            font-weight: 600;
        }

        .progress {
            background: #e6eef4;
            border-radius: 10px;
        }

        .progress-bar {
            background: var(--das-azul);
            border-radius: 10px;
        }

        .cumplimiento-numero {
            color: #375467;
            font-size: 12px;
            font-weight: 700;
        }

        .alert {
            border: none;
            border-radius: 8px;
            font-size: 13px;
        }

        .empty-state {
            padding: 35px 15px !important;
            color: var(--das-secundario);
            text-align: center;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .navbar-das {
                width: calc(100% - 190px);
                margin-left: 190px;
            }

            .layout-das {
                margin-left: 190px;
            }

            .content-das {
                padding: 20px 15px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 65px;
                padding: 15px 7px;
            }

            .sidebar .brand-das {
                padding: 10px 5px 20px;
                text-align: center;
                font-size: 20px;
            }

            .sidebar-title,
            .sidebar a:not(.brand-das) {
                font-size: 0;
            }

            .sidebar a:not(.brand-das) {
                justify-content: center;
                padding: 12px 5px;
            }

            .sidebar a i {
                margin: 0 !important;
                font-size: 18px;
            }

            .navbar-das {
                width: calc(100% - 65px);
                margin-left: 65px;
            }

            .layout-das {
                margin-left: 65px;
            }

            .content-das {
                padding: 16px 10px;
            }

            .page-title {
                font-size: 22px;
            }

            .card-body {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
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
@endphp

<nav class="navbar-das">
    <a href="{{ route('dashboard') }}" class="brand-das">DAS</a>

    <div class="user-info">
        @if(Auth::user()?->foto_perfil)
            <img
                src="{{ asset('storage/' . Auth::user()->foto_perfil) }}"
                class="user-photo"
                alt="Foto de perfil">
        @else
            <i class="bi bi-person-circle fs-3 text-secondary"></i>
        @endif

        <span>{{ Auth::user()->nombre ?? Auth::user()->usuario ?? 'Usuario' }}</span>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-light-das btn-sm">
                <i class="bi bi-box-arrow-right"></i> Salir
            </button>
        </form>
    </div>
</nav>

<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand-das">DAS</a>

    <div class="sidebar-top">
        <p class="sidebar-title">Menú principal</p>

        @if($esAdmin)
            <a href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="{{ route('usuarios') }}">
                <i class="bi bi-people"></i> Usuarios
            </a>

            <a href="{{ url('/roles') }}">
                <i class="bi bi-shield-lock"></i> Roles
            </a>

            <a href="{{ url('/bitacora') }}">
                <i class="bi bi-journal-text"></i> Bitácora
            </a>

            <a href="{{ url('/asignacion-horas') }}" class="active">
                <i class="bi bi-clock-history"></i> Asignación de Horas
            </a>
        @else
            <a href="{{ url('/mis-consultas') }}">
                <i class="bi bi-clipboard2-pulse"></i> Mis consultas
            </a>
        @endif
    </div>

    <div class="sidebar-bottom">
        <a href="{{ url('/perfil') }}">
            <i class="bi bi-person"></i> Mi perfil
        </a>
    </div>
</aside>

<div class="layout-das">
    <main class="content-das">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="page-title">Asignación de Horas</h1>
                <p class="page-subtitle mb-0">
                    Control mensual de horas programadas y ejecutadas.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-das btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Volver al dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Revisa los siguientes campos:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($esAdmin)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-1 fw-bold">
                        <i class="bi bi-clock-history section-icon me-2"></i>
                        Nueva asignación
                    </h5>
                    <small class="text-secondary">
                        Define el usuario, la tarea y las horas correspondientes al periodo.
                    </small>
                </div>

                <div class="card-body">
                    <form action="{{ route('asignacion-horas.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="usuario_id" class="form-label">Usuario</label>
                                <select name="usuario_id" id="usuario_id" class="form-select" required>
                                    <option value="">Seleccionar usuario</option>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}"
                                            @selected(old('usuario_id') == $usuario->id)>
                                            {{ $usuario->nombre }} {{ $usuario->apellido ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        <div class="mb-3">
                             <label for="nombre" class="form-label">Nombre de la tarea</label>
                             <input
                                 type="text"
                                 name="nombre"
                                 id="nombre"
                                 class="form-control"
                                 placeholder="Ej. Atención primaria"
                                 required
                             >
                            </div>

                            <div class="col-md-3">
                                <label for="horas_programadas" class="form-label">Horas mensuales</label>
                                <input
                                    type="number"
                                    name="horas_programadas"
                                    id="horas_programadas"
                                    class="form-control"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('horas_programadas') }}"
                                    placeholder="Ej. 160"
                                    required>
                            </div>

                            <div class="col-md-3">
                                <label for="mes" class="form-label">Mes</label>
                                <select name="mes" id="mes" class="form-select" required>
                                    @foreach($meses as $numero => $nombreMes)
                                        <option value="{{ $numero }}"
                                            @selected(old('mes', now()->month) == $numero)>
                                            {{ $nombreMes }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="anio" class="form-label">Año</label>
                                <input
                                    type="number"
                                    name="anio"
                                    id="anio"
                                    class="form-control"
                                    min="2020"
                                    max="2100"
                                    value="{{ old('anio', now()->year) }}"
                                    required>
                            </div>

                            <div class="col-md-3">
                                <label for="fecha_limite" class="form-label">Fecha límite</label>
                                <input
                                    type="date"
                                    name="fecha_limite"
                                    id="fecha_limite"
                                    class="form-control"
                                    value="{{ old('fecha_limite', now()->endOfMonth()->format('Y-m-d')) }}"
                                    required>
                            </div>

                            <div class="col-12 d-flex justify-content-end pt-2">
                                <button type="submit" class="btn btn-das px-4">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Asignar horas
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-1 fw-bold">Cumplimiento mensual</h5>
                    <small class="text-secondary">
                        Resumen de las horas registradas por periodo.
                    </small>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#e8f5fc;color:#087eb5;">
                    {{ $asignaciones->count() }} asignaciones
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            @if($esAdmin)
                                <th>Usuario</th>
                            @endif
                            <th>Tarea</th>
                            <th>Periodo</th>
                            <th>Programadas</th>
                            <th>Ejecutadas</th>
                            <th>Pendientes</th>
                            <th style="min-width:160px;">Cumplimiento</th>
                            <th>Fecha límite</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($asignaciones as $asignacion)
                            @php
                                $programadas = (float) $asignacion->horas_programadas;
                                $ejecutadas = (float) $asignacion->horas_ejecutadas;
                                $pendientes = max(0, $programadas - $ejecutadas);
                                $porcentaje = $programadas > 0
                                    ? round(($ejecutadas / $programadas) * 100)
                                    : 0;
                            @endphp

                            <tr>
                                @if($esAdmin)
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $asignacion->usuario?->nombre ?? 'Usuario eliminado' }}
                                        </div>
                                        <small class="text-secondary">
                                            {{ $asignacion->usuario?->apellido ?? '' }}
                                        </small>
                                    </td>
                                @endif

                                <td>
                                    <span class="fw-semibold">
                                        {{ $asignacion->nombre ?: 'Sin tarea asignada' }}
                                    </span>
                                </td>

                                <td class="periodo">
                                    {{ $meses[$asignacion->mes] ?? 'Mes no válido' }}
                                    {{ $asignacion->anio }}
                                </td>

                                <td class="horas">
                                    {{ number_format($programadas, 2, ',', '.') }} h
                                </td>

                                <td class="horas">
                                    {{ number_format($ejecutadas, 2, ',', '.') }} h
                                </td>

                                <td class="horas">
                                    {{ number_format($pendientes, 2, ',', '.') }} h
                                </td>

                                <td>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="cumplimiento-numero">{{ $porcentaje }}%</span>
                                    </div>
                                    <div class="progress" style="height:7px;">
                                        <div
                                            class="progress-bar"
                                            role="progressbar"
                                            style="width:{{ min(100, $porcentaje) }}%;"
                                            aria-valuenow="{{ $porcentaje }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                </td>

                                <td class="text-nowrap">
                                    {{ $asignacion->fecha_limite
                                        ? \Carbon\Carbon::parse($asignacion->fecha_limite)->format('d/m/Y')
                                        : 'Sin fecha' }}
                                </td>
                                @if($esAdmin)
                                    <td class="text-center">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarHoras{{ $asignacion->id }}">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Editar horas
                                        </button>
                                    </td>
                                    @if($esAdmin)
    

<div class="modal fade"
     id="editarHoras{{ $asignacion->id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow rounded-4">

            <form action="{{ route('asignacion-horas.update', $asignacion->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header border-0">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-clock-history me-2 text-primary"></i>
                            Editar horas
                        </h5>
                        <small class="text-secondary">
                            {{ $asignacion->usuario?->nombre ?? 'Usuario' }}
                            {{ $asignacion->usuario?->apellido ?? '' }}
                        </small>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body pt-0">

                    <div class="rounded-3 p-3 mb-3"
                         style="background: #f1f8fc;">
                        <small class="text-secondary d-block">Tarea</small>
                        <strong>{{ $asignacion->nombre ?: 'Sin nombre' }}</strong>
                        <div class="small text-secondary mt-1">
                            Período: {{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}
                        </div>
                    </div>

                    <!-- Horas programadas -->
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-check text-primary me-1"></i>
                        Horas programadas
                    </label>

                    <div class="input-group mb-2">
                        <input type="number"
                               class="form-control text-center fw-bold"
                               id="programadas{{ $asignacion->id }}"
                               name="horas_programadas"
                               value="{{ $asignacion->horas_programadas }}"
                               min="{{ $asignacion->horas_ejecutadas }}"
                               max="9999"
                               step="1"
                               required>
                    </div>

                    <!-- Horas ejecutadas -->
                    <label class="form-label fw-semibold mt-3">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        Horas ejecutadas
                    </label>

                    <div class="input-group mb-2">
                        <input type="number"
                               class="form-control text-center fw-bold"
                               id="ejecutadas{{ $asignacion->id }}"
                               name="horas_ejecutadas"
                               value="{{ $asignacion->horas_ejecutadas }}"
                               min="0"
                               max="{{ $asignacion->horas_programadas }}"
                               step="1"
                               required>
                    </div>

                    <small class="text-secondary">
                        Puedes ajustar ambas cantidades con los botones o escribirlas directamente.
                    </small>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light border"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@endif
        @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $esAdmin ? 8 : 7 }}" class="empty-state">
                                    <i class="bi bi-calendar2-x fs-3 d-block mb-2"></i>
                                    Todavía no hay asignaciones de horas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>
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
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

