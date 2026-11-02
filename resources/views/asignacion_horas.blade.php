
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignación de Tareas - DAS</title>

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    @include('partials.das-estilos')

    <style>
    :root {
        --das-azul: #168ac4;
        --das-azul-hover: #0875a9;
        --das-celeste: #e8f5fc;
        --das-fondo: #f5f8fb;
        --das-texto: #263746;
        --das-secundario: #718394;
        --das-borde: #e1e8ef;
        --das-sidebar: #172536;
        --das-sidebar-hover: #24384c;
        --das-sidebar-ancho: 220px;
        --das-navbar-alto: 68px;
    }

    * {
        box-sizing: border-box;
    }

    html {
        min-height: 100%;
    }

    body {
        margin: 0;
        background: var(--das-fondo);
        color: var(--das-texto);
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    /* =========================
       BARRA LATERAL
    ========================= */

    .sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 1040;
        display: flex;
        flex-direction: column;
        width: var(--das-sidebar-ancho);
        height: 100vh;
        padding: 20px 13px 14px;
        overflow-y: auto;
        background: var(--das-sidebar);
        border-right: 1px solid #26384a;
    }

    .sidebar .brand-das {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 53px;
        margin-bottom: 26px;
        padding: 5px 11px;
        color: #fff;
        font-size: 23px;
        font-weight: 700;
        text-decoration: none;
    }

    .sidebar .brand-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--das-azul);
        color: #fff;
        font-size: 20px;
    }

    .sidebar-title {
        margin: 0 12px 12px;
        color: #91a4b8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .sidebar-top {
        flex: 1;
        min-height: 0;
    }

    .sidebar a:not(.brand-das) {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 43px;
        margin-bottom: 5px;
        padding: 11px 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        color: #c4d0dd;
        font-size: 13px;
        text-decoration: none;
        transition: background .18s ease, color .18s ease;
    }

    .sidebar a:not(.brand-das) i {
        width: 19px;
        flex-shrink: 0;
        font-size: 17px;
        text-align: center;
    }

    .sidebar a:not(.brand-das):hover {
        background: var(--das-sidebar-hover);
        color: #fff;
    }

    .sidebar a.active {
        background: #24465f;
        color: #8dd7ff;
        border-color: #315774;
        font-weight: 600;
    }

    .sidebar-bottom {
        flex-shrink: 0;
        margin-top: 16px;
        padding-top: 13px;
        border-top: 1px solid #344456;
    }

    .sidebar-bottom a {
        margin-bottom: 0 !important;
    }

    /* =========================
       BARRA SUPERIOR
    ========================= */

    .navbar-das {
        position: sticky;
        top: 0;
        z-index: 1030;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: calc(100% - var(--das-sidebar-ancho));
        height: var(--das-navbar-alto);
        margin-left: var(--das-sidebar-ancho);
        padding: 0 28px;
        background: #fff;
        border-bottom: 1px solid var(--das-borde);
    }

    .navbar-das > .brand-das {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #197fb4;
        font-size: 21px;
        font-weight: 700;
        text-decoration: none;
    }

    .navbar-das .brand-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: var(--das-celeste);
        color: var(--das-azul);
        font-size: 19px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-photo {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border: 1px solid var(--das-borde);
        border-radius: 50%;
        object-fit: cover;
    }

    .user-photo-default {
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--das-celeste);
        color: var(--das-azul);
        font-size: 20px;
    }

    .user-details {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .user-name {
        max-width: 180px;
        overflow: hidden;
        color: var(--das-texto);
        font-size: 13px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-role {
        color: var(--das-secundario);
        font-size: 11px;
    }

    .navbar-divider {
        width: 1px;
        height: 30px;
        background: var(--das-borde);
    }

    .logout-form {
        margin: 0;
    }

    .btn-salir-das {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 37px;
        padding: 8px 13px;
        border: 1px solid var(--das-borde);
        border-radius: 8px;
        background: #fff;
        color: #526779;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background .18s, color .18s;
    }

    .btn-salir-das:hover {
        background: #fff1f0;
        color: #c43d3d;
    }

    /* =========================
       CONTENIDO PRINCIPAL
    ========================= */

    .layout-das {
        min-height: calc(100vh - var(--das-navbar-alto));
        margin-left: var(--das-sidebar-ancho);
    }

    .content-das {
        width: 100%;
        min-width: 0;
        padding: 27px 30px 35px;
    }

    .page-title {
        margin: 0 0 6px;
        color: #23384a;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.3;
    }

    .page-subtitle {
        margin: 0 0 24px;
        color: var(--das-secundario);
        font-size: 13px;
        line-height: 1.6;
    }

    /* =========================
       BOTONES
    ========================= */

    .btn-das {
        border: 1px solid var(--das-azul);
        background: var(--das-azul);
        color: #fff;
    }

    .btn-das:hover {
        border-color: var(--das-azul-hover);
        background: var(--das-azul-hover);
        color: #fff;
    }

    .btn-light-das {
        border: 1px solid #d3ebf8;
        background: var(--das-celeste);
        color: var(--das-azul-hover);
    }

    .btn-light-das:hover {
        background: #d5edf9;
        color: #075f88;
    }

    .btn-outline-das {
        border: 1px solid #c9dce8;
        background: #fff;
        color: var(--das-azul-hover);
    }

    .btn-outline-das:hover {
        background: var(--das-celeste);
        color: #075f88;
    }

    /* =========================
       TARJETAS Y FORMULARIOS
    ========================= */

    .card {
        overflow: hidden;
        border: 1px solid var(--das-borde) !important;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(35, 56, 74, .035) !important;
    }

    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--das-borde);
        background: #fff !important;
        color: var(--das-texto);
        font-weight: 600;
    }

    .card-body {
        padding: 21px;
    }

    .section-icon {
        color: var(--das-azul);
    }

    .form-label {
        margin-bottom: 7px;
        color: #405666;
        font-size: 12px;
        font-weight: 600;
    }

    .form-control,
    .form-select {
        min-height: 39px;
        border: 1px solid #d5e1e9;
        border-radius: 7px;
        color: var(--das-texto);
        font-size: 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #80c7e8;
        box-shadow: 0 0 0 .18rem rgba(22, 138, 196, .12);
    }

    /* =========================
       TABLAS
    ========================= */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .table {
        margin-bottom: 0;
        color: var(--das-texto);
        font-size: 12px;
        vertical-align: middle;
    }

    .table thead th {
        padding: 13px 15px;
        border-bottom: 1px solid var(--das-borde);
        background: #f0f7fb;
        color: #405b6e;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 13px 15px;
        border-color: #edf1f5;
    }

    .table tbody tr:hover > * {
        background: #f8fbfd;
    }

    .periodo,
    .horas {
        font-weight: 600;
        white-space: nowrap;
    }

    .progress {
        overflow: hidden;
        height: 7px;
        border-radius: 10px;
        background: #e7eef4;
    }

    .progress-bar {
        border-radius: 10px;
        background: var(--das-azul);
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

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="page-title">Asignación de Tareas</h1>
                <p class="page-subtitle mb-0">
                    Control mensual de horas programadas y ejecutadas.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if($esAdmin)
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-das btn-sm px-3">
                        <i class="bi bi-arrow-left me-1"></i> Volver al dashboard
                    </a>
                @endif

                {{-- Botón que abre el formulario para asignar una tarea --}}
                @if($esAdmin)
                    <button type="button" class="btn btn-das btn-sm px-3" data-bs-toggle="modal" data-bs-target="#nuevaAsignacion">
                        <i class="bi bi-plus-circle me-1"></i> Nueva asignación
                    </button>
                @endif
            </div>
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
                            @if($esAdmin)
                                <th class="text-center">Acciones</th>
                            @endif
                        </tr>
                    </thead>



<tbody>
    @forelse($asignaciones as $asignacion)
        @php
            $programadas = (float) ($asignacion->horas_programadas ?? 0);
            $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);

            $pendientes = max(0, $programadas - $ejecutadas);

            $porcentaje = $programadas > 0
                ? round(($ejecutadas / $programadas) * 100)
                : 0;

            $porcentajeBarra = min(100, max(0, $porcentaje));
        @endphp

        <tr>
            {{-- Usuario: solo visible para administrador --}}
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

            {{-- Tarea --}}
            <td>
                <span class="fw-semibold">
                    {{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}
                </span>
                @if($asignacion->actividad?->tipoActividad)
                    <small class="text-secondary d-block">
                        {{ $asignacion->actividad->tipoActividad->nombre }}
                    </small>
                @endif
            </td>

            {{-- Período --}}
            <td class="periodo">
                {{ $meses[$asignacion->mes] ?? 'Mes no válido' }}
                {{ $asignacion->anio }}
            </td>

            {{-- Horas programadas --}}
            <td class="horas">
                {{ number_format($programadas, 2, ',', '.') }} h
            </td>

            {{-- Horas ejecutadas --}}
            <td class="horas">
                {{ number_format($ejecutadas, 2, ',', '.') }} h
            </td>

            {{-- Horas pendientes --}}
            <td class="horas">
                {{ number_format($pendientes, 2, ',', '.') }} h
            </td>

            {{-- Cumplimiento --}}
            <td style="min-width: 130px;">
                <div class="d-flex justify-content-between mb-2">
                    <span class="cumplimiento-numero">
                        {{ $porcentaje }}%
                    </span>
                </div>

                <div class="progress" style="height: 7px;">
                    <div
                        class="progress-bar"
                        role="progressbar"
                        style="width: {{ $porcentajeBarra }}%;"
                        aria-valuenow="{{ $porcentaje }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>
            </td>

            {{-- Fecha límite --}}
            <td class="text-nowrap">
                {{ $asignacion->fecha_limite
                    ? \Carbon\Carbon::parse($asignacion->fecha_limite)->format('d/m/Y')
                    : 'Sin fecha' }}
            </td>

            {{-- Botón para abrir el modal --}}
            @if($esAdmin)
                <td class="text-center">
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary text-nowrap"
                        data-bs-toggle="modal"
                        data-bs-target="#editarHoras{{ $asignacion->id }}">

                        <i class="bi bi-pencil-square me-1"></i>
                        Editar horas
                    </button>
                </td>
            @endif
        </tr>

    @empty
        <tr>
            <td
                colspan="{{ $esAdmin ? 9 : 7 }}"
                class="empty-state text-center">

                <i class="bi bi-calendar2-x fs-3 d-block mb-2"></i>
                Todavía no hay tareas asignadas.
            </td>
        </tr>
    @endforelse
</tbody>


                </table>
                
@if($esAdmin)
    @foreach($asignaciones as $asignacion)
        <div
            class="modal fade"
            id="editarHoras{{ $asignacion->id }}"
            tabindex="-1"
            aria-labelledby="tituloEditarHoras{{ $asignacion->id }}"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow rounded-4">

                    <form
                        action="{{ route('asignacion-horas.update', $asignacion->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="modal-header border-0">
                            <div>
                                <h5
                                    class="modal-title fw-bold"
                                    id="tituloEditarHoras{{ $asignacion->id }}">

                                    <i class="bi bi-clock-history me-2 text-primary"></i>
                                    Editar horas
                                </h5>

                                <small class="text-secondary">
                                    {{ $asignacion->usuario?->nombre ?? 'Usuario' }}
                                    {{ $asignacion->usuario?->apellido ?? '' }}
                                </small>
                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Cerrar">
                            </button>
                        </div>

                        <div class="modal-body pt-0">
                            <div
                                class="rounded-3 p-3 mb-3"
                                style="background: #f1f8fc;">

                                <small class="text-secondary d-block">
                                    Tarea asignada
                                </small>

                                <strong>
                                    {{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}
                                </strong>

                                @if($asignacion->actividad?->tipoActividad)
                                    <small class="text-secondary d-block">
                                        {{ $asignacion->actividad->tipoActividad->nombre }}
                                    </small>
                                @endif

                                <div class="small text-secondary mt-1">
                                    Período:
                                    {{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}
                                </div>
                            </div>

                            <label
                                for="programadas{{ $asignacion->id }}"
                                class="form-label fw-semibold">

                                <i class="bi bi-calendar-check text-primary me-1"></i>
                                Horas programadas
                            </label>

                            <input
                                type="number"
                                class="form-control text-center fw-bold"
                                id="programadas{{ $asignacion->id }}"
                                name="horas_programadas"
                                value="{{ $asignacion->horas_programadas }}"
                                min="0"
                                max="9999"
                                step="0.5"
                                required>

                            <label
                                for="ejecutadas{{ $asignacion->id }}"
                                class="form-label fw-semibold mt-3">

                                <i class="bi bi-check-circle text-success me-1"></i>
                                Horas ejecutadas
                            </label>

                            <input
                                type="number"
                                class="form-control text-center fw-bold"
                                id="ejecutadas{{ $asignacion->id }}"
                                name="horas_ejecutadas"
                                value="{{ $asignacion->horas_ejecutadas }}"
                                min="0"
                                max="9999"
                                step="0.5"
                                required>

                            <small class="text-secondary d-block mt-2">
                                Ajusta las cantidades y guarda los cambios
                                para actualizar el cumplimiento.
                            </small>
                        </div>

                        <div class="modal-footer border-0">
                            <button
                                type="button"
                                class="btn btn-light border"
                                data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-check-lg me-1"></i>
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif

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
{{-- Modal: nueva asignación de horas --}}
@if($esAdmin)
    <div class="modal fade" id="nuevaAsignacion" tabindex="-1" aria-labelledby="tituloNuevaAsignacion" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('asignacion-horas.store') }}" method="POST">
                    @csrf
                    {{-- Sirve para saber que los errores vienen de este formulario --}}
                    <input type="hidden" name="formulario" value="nueva_asignacion">

                    <div class="modal-header border-0">
                        <div>
                            <h5 class="modal-title fw-bold" id="tituloNuevaAsignacion">
                                <i class="bi bi-clock-history me-2 text-primary"></i>
                                Nueva asignación
                            </h5>
                            <small class="text-secondary">
                                Define el usuario, la tarea y las horas correspondientes al periodo.
                            </small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        {{-- Errores del formulario, para que se vean dentro de la ventana --}}
                        @if($errors->any() && old('formulario') === 'nueva_asignacion')
                            <div class="alert alert-danger py-2">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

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

                            <div class="col-md-6">
                                <label for="actividad_id" class="form-label">Actividad</label>
                                <select name="actividad_id" id="actividad_id" class="form-select" required>
                                    <option value="">Seleccionar actividad</option>
                                    @foreach($tiposActividad as $tipo)
                                        @if($tipo->actividades->isNotEmpty())
                                            <optgroup label="{{ $tipo->nombre }}">
                                                @foreach($tipo->actividades as $actividad)
                                                    <option value="{{ $actividad->id }}"
                                                        @selected(old('actividad_id') == $actividad->id)>
                                                        {{ $actividad->nombre }}@if($actividad->establecimiento) — {{ $actividad->establecimiento->nombre }}@endif
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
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

                            <div class="col-md-6">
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

                            <div class="col-md-6">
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

                            <div class="col-md-6">
                                <label for="fecha_limite" class="form-label">Fecha límite</label>
                                <input
                                    type="date"
                                    name="fecha_limite"
                                    id="fecha_limite"
                                    class="form-control"
                                    value="{{ old('fecha_limite', now()->endOfMonth()->format('Y-m-d')) }}"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-das px-4">
                            <i class="bi bi-plus-circle me-1"></i>
                            Asignar horas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Si al asignar una tarea hubo errores, se vuelve a abrir el formulario con los datos escritos
    @if($errors->any() && old('formulario') === 'nueva_asignacion')
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('nuevaAsignacion')).show();
        });
    @endif
</script>
</body>
</html>

