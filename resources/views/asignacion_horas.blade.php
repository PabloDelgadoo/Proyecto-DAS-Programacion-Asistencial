
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignación de Horas - DAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
  <style>
        body{margin:0;background:#f4f8fc;color:#263746;font-family:Arial,sans-serif}
        .navbar-das{background:#fff;min-height:64px;padding:12px 25px;display:flex;justify-content:space-between;align-items:center}
        .brand-das{color:#168ac4;font-size:23px;font-weight:bold;text-decoration:none}
        .user-info{display:flex;align-items:center;gap:10px}
        .user-photo{width:38px;height:38px;border-radius:50%;object-fit:cover}
        .layout-das{display:flex;min-height:calc(100vh - 64px)}
        .sidebar-das{width:230px;background:#fff;padding:25px 15px;flex-shrink:0}
        .sidebar-das a{display:block;padding:12px 15px;margin-bottom:6px;color:#465b6b;text-decoration:none;border-radius:7px}
        .sidebar-das a:hover,.sidebar-das a.active{background:#e6f5fc;color:#087eb5}
        .content-das{flex:1;min-width:0;padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:25px}
        .section-title{font-size:19px;font-weight:700;margin-bottom:20px}
        .form-control,.form-select{border-radius:7px;min-height:40px}
        .btn-das{background:#168ac4;color:#fff;border:none}
        .btn-das:hover{background:#0875a9;color:#fff}
        .btn-light-das{background:#e8f5fc;color:#087eb5;border:none}
        .btn-light-das:hover{background:#d5edf9;color:#075f88}
        .table{vertical-align:middle;margin-bottom:0}
        .table thead th{background:#eaf5fb;color:#375467;font-weight:600;white-space:nowrap}
        .table td,.table th{padding:13px 12px}
        .table-responsive{overflow-x:auto}
        .estado-activo{color:#16834a;font-weight:600}
        .estado-inactivo{color:#c0392b;font-weight:600}
        .consulta-item{display:block;margin-bottom:4px;color:#405666}
        .modal-content{border:none;border-radius:12px}
        .modal-header,.modal-footer{border:none}
        .modal-header{padding-bottom:5px}
        .modal-body{padding:20px 24px}
        .modal-footer{padding-top:5px}
        .acciones{display:flex;gap:6px;flex-wrap:wrap;min-width:240px}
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
        @media(max-width:850px){
            .layout-das{flex-direction:column}
            .sidebar-das{width:100%;padding:10px}
            .sidebar-das a{display:inline-block;margin:3px}
            .content-das{padding:18px}
        }
    </style>
</head>
<body>
@php
    $esAdmin = Auth::user()?->rol === 'Administrador';
    $usuarios = $usuarios ?? collect();
    $consultas = $consultas ?? collect();
    $establecimientos = $establecimientos ?? collect();
@endphp

<nav class="navbar-das">
    <a href="{{ route('dashboard') }}" class="brand-das">DAS</a>
    <div class="user-info">
        @if(Auth::user()?->foto_perfil)
            <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" class="user-photo" alt="Foto de perfil">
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

<div class="layout-das">
           <aside class="sidebar">
                <a href="{{ route('dashboard') }}" class="brand-das">DAS</a>
            <p class="sidebar-title">Menú principal</p>
            @if (Auth::user()?->rol === 'Administrador')
            <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a href="{{ route('usuarios') }}"><i class="bi bi-people me-2"></i>Usuarios</a>
            <a href="{{ url('/roles') }}"><i class="bi bi-shield-lock me-2"></i>Roles</a>
            <a href="{{ url('/bitacora') }}"><i class="bi bi-journal-text me-2"></i>Bitácora
            </a><a href="{{ url('/asignacion-horas') }}" class="active"><i class="bi bi-journal-text me-2"></i>Asignación de Horas</a>
                
            @endif
            @if (Auth::user()?->rol === 'Usuario')
            <a href="/mis-consultas">
                <i class="bi  me-2"></i>Mis consultas
            </a>
            @endif
            <div class="sidebar-bottom">
                <a href="/perfil" class="profile-link">
                 <i class="icon-user"></i> Mi perfil
                </a>
            </div>
        </aside>
    <main class="content-das">
        <h1 class="page-title">Gestión de usuarios</h1>
        <p class="page-subtitle">Administra usuarios, establecimientos y consultas asignadas.</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
<body class="bg-light">
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Asignación de Horas</h3>
            <p class="text-secondary mb-0">
                Control mensual de horas programadas y ejecutadas.
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($esAdmin)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-clock-history text-primary"></i>
                    Nueva asignación
                </h5>
            </div>

            <div class="card-body">
                <form action="{{ route('asignacion-horas.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Usuario</label>
                            <select name="usuario_id" class="form-select" required>
                                <option value="">Seleccionar usuario</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}"
                                        @selected(old('usuario_id') == $usuario->id)>
                                        {{ $usuario->nombre }}
                                        {{ $usuario->apellido ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Horas mensuales</label>
                            <input type="number"
                                   name="horas_programadas"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('horas_programadas') }}"
                                   placeholder="Ej. 160"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Mes</label>
                            <select name="mes" class="form-select" required>
                                @foreach([
                                    1 => 'Enero', 2 => 'Febrero',
                                    3 => 'Marzo', 4 => 'Abril',
                                    5 => 'Mayo', 6 => 'Junio',
                                    7 => 'Julio', 8 => 'Agosto',
                                    9 => 'Septiembre', 10 => 'Octubre',
                                    11 => 'Noviembre', 12 => 'Diciembre'
                                ] as $numero => $nombre)
                                    <option value="{{ $numero }}"
                                        @selected(old('mes', now()->month) == $numero)>
                                        {{ $nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Año</label>
                            <input type="number"
                                   name="anio"
                                   class="form-control"
                                   min="2020"
                                   max="2100"
                                   value="{{ old('anio', now()->year) }}"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha límite</label>
                            <input type="date"
                                   name="fecha_limite"
                                   class="form-control"
                                   value="{{ old('fecha_limite', now()->endOfMonth()->format('Y-m-d')) }}"
                                   required>
                        </div>
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre de la tarea</label>
                            
                                <input
                                    type="text"
                                    name="nombre"
                                    id="nombre"
                                    class="form-control @error('nombre') is-invalid @enderror"
                                    value="{{ old('nombre') }}"
                                    placeholder="Ej. Atención de consultas de salud mental"
                                    required
                                >
                            
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle"></i>
                                Asignar horas
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Cumplimiento mensual</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        @if($esAdmin)
                            <th>Usuario</th>
                        @endif
                        <th>Periodo</th>
                        <th>Horas programadas</th>
                        <th>Horas ejecutadas</th>
                        <th>Pendientes</th>
                        <th>Cumplimiento</th>
                        <th>Fecha límite</th>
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

                            $meses = [
                                1 => 'Enero', 2 => 'Febrero',
                                3 => 'Marzo', 4 => 'Abril',
                                5 => 'Mayo', 6 => 'Junio',
                                7 => 'Julio', 8 => 'Agosto',
                                9 => 'Septiembre', 10 => 'Octubre',
                                11 => 'Noviembre', 12 => 'Diciembre'
                            ];
                        @endphp

                        <tr>
                            @if($esAdmin)
                                <td>
                                    {{ $asignacion->usuario?->nombre ?? 'Usuario eliminado' }}
                                    {{ $asignacion->usuario?->apellido ?? '' }}
                                </td>
                            @endif
                            <td>
                                {{ $meses[$asignacion->mes] }}
                                {{ $asignacion->anio }}
                            </td>
                            <td>{{ number_format($programadas, 2, ',', '.') }} h</td>
                            <td>{{ number_format($ejecutadas, 2, ',', '.') }} h</td>
                            <td>{{ number_format($pendientes, 2, ',', '.') }} h</td>
                            <td style="min-width: 150px;">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $porcentaje }}%</span>
                                </div>
                                <div class="progress" style="height: 7px;">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ min(100, $porcentaje) }}%">
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ $asignacion->fecha_limite->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $esAdmin ? 7 : 6 }}"
                                class="text-center text-secondary py-4">
                                Todavía no hay asignaciones de horas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
