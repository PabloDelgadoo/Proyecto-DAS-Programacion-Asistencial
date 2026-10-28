
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS - Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/das.css') }}" rel="stylesheet">
<style>
    body {
        margin: 0;
        background: #f4f8fc;
        color: #263746;
        font-family: Arial, sans-serif;
    }

    .layout-das {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 250px;
        height: 100vh;
        box-sizing: border-box;
        background: #0f172a;
        border-right: 1px solid #1e293b;
        padding: 20px 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        z-index: 1000;
    }

.sidebar-top {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
}

    .sidebar .brand-das {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 12px 22px;
        font-size: 20px;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: #ffffff;
        text-decoration: none;
        border-bottom: 1px solid #1e293b;
        margin-bottom: 16px;
    }

    .sidebar .brand-das span.subbrand {
        display: block;
        font-size: 10px;
        color: #38bdf8;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .sidebar-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 16px 10px 8px;
        margin: 0;
    }

    .sidebar-title .step-badge {
        background: #1e293b;
        color: #94a3b8;
        font-size: 10px;
        padding: 1px 5px;
        border-radius: 4px;
        font-weight: 700;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 4px;
        border-radius: 6px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 500;
        transition: all 0.2s ease-in-out;
    }

    .sidebar a:hover {
        background: #1e293b;
        color: #f1f5f9;
    }

    .sidebar a.active {
        background: #132337;
        color: #00bfa5;
        font-weight: 600;
        border-left: 3px solid #00bfa5;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .sidebar a.active i,
    .sidebar a.active svg {
        color: #00bfa5;
    }

    .sidebar .sidebar-subitem {
        padding-left: 32px;
        font-size: 13px;
        position: relative;
    }

    .sidebar .sidebar-subitem::before {
        content: "";
        position: absolute;
        left: 18px;
        top: 0;
        bottom: 0;
        width: 1px;
        background: #1e293b;
    }


.sidebar-top {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
}

.sidebar-bottom {
    margin-top: auto;
    padding-top: 14px;
    border-top: 1px solid #1e293b;
    flex-shrink: 0;
}


    .main-wrapper {
        margin-left: 250px;
        width: calc(100% - 250px);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .navbar-das {
        background: #ffffff;
        min-height: 64px;
        padding: 0 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e1ecf4;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-photo {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
    }

    .content-das {
        flex: 1;
        padding: 28px;
    }

    .page-title {
        margin-bottom: 5px;
        font-size: 27px;
        font-weight: 700;
    }

    .page-subtitle {
        color: #718394;
        margin-bottom: 25px;
    }

    .section-title {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .form-control,
    .form-select {
        border-radius: 7px;
        min-height: 40px;
    }

    .form-control-clean {
        min-height: 36px;
        padding: 6px 10px;
        font-size: 13px;
        border-radius: 6px;
    }

    .btn-das {
        background: #00bfa5;
        color: #0f172a;
        font-weight: 600;
        border: none;
    }

    .btn-das:hover {
        background: #009e89;
        color: #ffffff;
    }

    .btn-light-das {
        background: #e8f5fc;
        color: #087eb5;
        border: none;
    }

    .btn-light-das:hover {
        background: #d5edf9;
        color: #075f88;
    }

    .table {
        vertical-align: middle;
        margin-bottom: 0;
    }

    .table thead th {
        background: #eaf5fb;
        color: #375467;
        font-weight: 600;
        white-space: nowrap;
    }

    .table td,
    .table th {
        padding: 13px 12px;
    }

    .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    .estado-activo {
        color: #00bfa5;
        font-weight: 600;
    }

    .estado-inactivo {
        color: #e11d48;
        font-weight: 600;
    }

    .consulta-item {
        display: block;
        margin-bottom: 4px;
        color: #405666;
    }

    .acciones {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        min-width: 240px;
    }

    .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .modal-header,
    .modal-footer {
        border: none;
        min-height: auto;
    }

    .modal-header {
        padding-bottom: 5px;
    }

    .modal-title {
        font-size: 17px;
    }

    .modal-body {
        padding: 20px 24px;
    }

    .modal-body .form-label {
        margin-bottom: 4px;
        font-size: 13px;
    }

    .modal-footer {
        padding-top: 5px;
    }

    .modal-footer .btn {
        padding: 7px 12px;
        font-size: 13px;
    }

/* Columna Acciones */
.col-acciones {
    width: 290px;
    min-width: 290px;
    vertical-align: middle;
    text-align: center;
}

/* Alineación uniforme de los botones */
.acciones {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 6px;
    width: 100%;
    max-width: 200px;
    margin: 0 auto;
}

.acciones .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    min-height: 34px;
    white-space: nowrap;
}

    @media (max-width: 850px) {
        .layout-das {
            flex-direction: column;
        }

        .sidebar {
            position: relative;
            top: auto;
            left: auto;
            bottom: auto;
            width: 100%;
            height: auto;
            min-height: auto;
            padding: 12px;
            border-right: none;
            border-bottom: 1px solid #1e293b;
        }

        .sidebar a {
            display: inline-flex;
            width: auto;
            max-width: 100%;
            margin: 2px;
        }

        .sidebar-bottom {
            margin-top: 10px;
        }

        .main-wrapper {
            margin-left: 0;
            width: 100%;
            min-height: auto;
        }

        .navbar-das {
            padding: 10px 18px;
        }

        .content-das {
            padding: 18px;
        }
    }

    @media (max-width: 576px) {
        .modal-body {
            padding: 12px !important;
        }
    }
</style>
    @include('partials.das-estilos')
</head>
<body>
@php
    $esAdmin = Auth::user()?->rol === 'Administrador';
    $usuarios = $usuarios ?? collect();
    $consultas = $consultas ?? collect();
    $establecimientos = $establecimientos ?? collect();
@endphp

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <h1 class="page-title">Gestión de usuarios</h1>
                <p class="page-subtitle">Administra usuarios, establecimientos y consultas asignadas.</p>
            </div>

            {{-- Botón que abre el formulario para crear un usuario --}}
            @if($esAdmin)
                <button type="button" class="btn btn-das px-3" data-bs-toggle="modal" data-bs-target="#crearUsuario">
                    <i class="bi bi-person-plus me-1"></i>Nuevo usuario
                </button>
            @endif
        </div>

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


        <section>
            <h2 class="section-title"><i class="bi bi-people me-2"></i>Usuarios registrados</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>RUT</th>
                            <th>Cuenta</th>
                            <th>Rol</th>
                            <th>Establecimiento</th>
                            <th>Consultas asignadas</th>
                            <th>Estado</th>
                            @if($esAdmin)
                                <th>Acciones</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $u)
                            @php
                                $consultasUsuario = $consultas->where('usuario_id', $u->id);
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($u->foto_perfil)
                                            <img src="{{ asset('storage/' . $u->foto_perfil) }}" class="user-photo" alt="Foto de {{ $u->nombre }}">
                                        @else
                                            <i class="bi bi-person-circle fs-3 text-secondary"></i>
                                        @endif
                                        <span>{{ $u->nombre }} {{ $u->apellido }}</span>
                                    </div>
                                </td>
                                <td>{{ $u->rut }}</td>
                                <td>{{ $u->usuario }}</td>
                                <td>{{ $u->rol }}</td>
                                <td>{{ $u->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}</td>
                                <td>
                                    @forelse($consultasUsuario as $consulta)
                                        <span class="consulta-item">{{ $consulta->nombre }}</span>
                                    @empty
                                        <span class="text-secondary">Sin consultas</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if((int)$u->estado === 1)
                                        <span class="estado-activo">● Activo</span>
                                    @else
                                        <span class="estado-inactivo">● Inactivo</span>
                                    @endif
                                </td>
                                @if($esAdmin)
                                    <td>
                                        <div class="acciones">
                                            <button type="button" class="btn btn-sm btn-light-das"
                                                data-bs-toggle="modal" data-bs-target="#editarUsuario{{ $u->id }}">
                                                <i class="bi bi-pencil"></i> Editar
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#quitarConsulta{{ $u->id }}">
                                                <i class="bi bi-dash-circle"></i> Quitar consulta
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $esAdmin ? 8 : 7 }}" class="text-center py-4">No hay usuarios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

@if($esAdmin)
    @foreach($usuarios as $u)
        <div class="modal fade modal-custom-das" id="editarUsuario{{ $u->id }}" tabindex="-1" aria-labelledby="editarUsuarioModalLabel{{ $u->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
<form action="{{ route('usuarios.actualizar', $u->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-header px-3 py-2 border-bottom">
        <div>
            <h5 class="modal-title fw-bold mb-1" id="editarUsuarioModalLabel{{ $u->id }}">Editar usuario</h5>
            <small class="text-secondary">Modifica los datos y permisos de la cuenta.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
    </div>
    <div class="modal-body p-3">
        <div class="row g-2">
            <div class="col-md-6">
                <label for="nombre{{ $u->id }}" class="form-label">Nombre</label>
                <input type="text" id="nombre{{ $u->id }}" name="nombre" class="form-control form-control-clean" value="{{ $u->nombre }}" maxlength="50" placeholder="Ej. Juan" autocomplete="given-name" required>
            </div>
            <div class="col-md-6">
                <label for="apellido{{ $u->id }}" class="form-label">Apellido</label>
                <input type="text" id="apellido{{ $u->id }}" name="apellido" class="form-control form-control-clean" value="{{ $u->apellido }}" maxlength="50" placeholder="Ej. Pérez" autocomplete="family-name" required>
            </div>
            <div class="col-md-6">
                <label for="rut{{ $u->id }}" class="form-label">RUT</label>
                <input type="text" id="rut{{ $u->id }}" name="rut" class="form-control form-control-clean" value="{{ $u->rut }}" maxlength="12" placeholder="12.345.678-9" data-rut required>
            </div>
            <div class="col-md-6">
                <label for="usuario{{ $u->id }}" class="form-label">Nombre de usuario</label>
                <input type="text" id="usuario{{ $u->id }}" name="usuario" class="form-control form-control-clean" value="{{ $u->usuario }}" placeholder="Ej. jperez" autocomplete="username" maxlength="30" required>
            </div>
            <div class="col-md-6">
                <label for="email{{ $u->id }}" class="form-label">Correo electrónico</label>
                <input type="email" id="email{{ $u->id }}" name="email" class="form-control form-control-clean" value="{{ $u->email }}" placeholder="usuario@das.cl" maxlength="100">
            </div>
            <div class="col-md-6">
                <label for="rol{{ $u->id }}" class="form-label">Rol de usuario</label>
                <select id="rol{{ $u->id }}" name="rol" class="form-select form-control-clean" required>
                    <option value="Administrador" @selected($u->rol === 'Administrador')>Administrador</option>
                    <option value="Usuario" @selected($u->rol === 'Usuario')>Usuario</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="establecimiento{{ $u->id }}" class="form-label">Establecimiento</label>
                <select id="establecimiento{{ $u->id }}" name="establecimiento_id" class="form-select form-control-clean">
                    <option value="">Sin establecimiento</option>
                    @foreach ($establecimientos as $establecimiento)
                        <option value="{{ $establecimiento->id }}" @selected((string) $u->establecimiento_id === (string) $establecimiento->id)>{{ $establecimiento->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="estado{{ $u->id }}" class="form-label">Estado de la cuenta</label>
                <select id="estado{{ $u->id }}" name="estado" class="form-select form-control-clean" required>
                    <option value="1" @selected((int) $u->estado === 1)>Activo</option>
                    <option value="0" @selected((int) $u->estado === 0)>Inactivo</option>
                </select>
            </div>
        </div>
    </div>
    <div class="modal-footer px-3 py-2 bg-light border-top">
        <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-guardar-das px-4"><i class="bi bi-check2 me-1"></i>Guardar cambios</button>
    </div>
</form>
        </div>
    </div>
</div>

       

<div class="modal fade" id="quitarConsulta{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">

            <form action="{{ route('asignacion-horas.destroy', $u->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <!-- Encabezado -->
                <div class="modal-header border-0 pb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 46px; height: 46px; background: #fdecec; color: #dc3545;">
                            <i class="bi bi-trash3 fs-4"></i>
                        </div>

                        <div>
                            <h5 class="modal-title fw-bold mb-1">
                                Quitar tarea asignada
                            </h5>
                            <small class="text-secondary">
                                {{ $u->nombre }} {{ $u->apellido }}
                            </small>
                        </div>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <!-- Contenido -->
                <div class="modal-body pt-3">
                    <p class="text-secondary mb-3">
                        Selecciona la tarea que deseas quitar de este usuario.
                    </p>

                    <label for="asignacion_id_{{ $u->id }}" class="form-label fw-semibold">
                        Tarea asignada
                    </label>

                    <select
                        name="asignacion_id"
                        id="asignacion_id_{{ $u->id }}"
                        class="form-select"
                        required
                    >
                        <option value="">Seleccionar tarea...</option>
                        @foreach($u->asignacionesHoras as $asignacion)
                            <option value="{{ $asignacion->id }}">
                                {{ $asignacion->nombre }}
                            </option>
                        @endforeach
                    </select>

                    @if($u->asignacionesHoras->isEmpty())
                        <div class="alert alert-light border mt-3 mb-0 small text-secondary">
                            <i class="bi bi-info-circle me-1"></i>
                            Este usuario no tiene tareas asignadas para quitar.
                        </div>
                    @else
                        <div class="mt-3 small text-secondary">
                            <i class="bi bi-info-circle me-1"></i>
                            La tarea seleccionada se eliminará de forma permanente.
                        </div>
                    @endif
                </div>

                <!-- Botones -->
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn btn-danger"
                        @disabled($u->asignacionesHoras->isEmpty())
                    >
                        <i class="bi bi-trash3 me-1"></i>
                        Quitar tarea
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

    @endforeach
@endif

{{-- Modal: crear usuario --}}
@if($esAdmin)
    <div class="modal fade" id="crearUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf
                    {{-- Sirve para saber que los errores vienen de este formulario --}}
                    <input type="hidden" name="formulario" value="crear_usuario">

                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Crear usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Errores del formulario, para que se vean dentro de la ventana --}}
                        @if($errors->any() && old('formulario') === 'crear_usuario')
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
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" maxlength="50" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellido</label>
                                <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" maxlength="50" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">RUT</label>
                                <input type="text" name="rut" class="form-control" value="{{ old('rut') }}" maxlength="12" placeholder="12.345.678-9" data-rut required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Usuario</label>
                                <input type="text" name="usuario" class="form-control" value="{{ old('usuario') }}" maxlength="30" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" maxlength="100" placeholder="usuario@das.cl" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rol</label>
                                <select name="rol" class="form-select" required>
                                    <option value="">Seleccionar rol</option>
                                    <option value="Administrador" @selected(old('rol') === 'Administrador')>Administrador</option>
                                    <option value="Usuario" @selected(old('rol') === 'Usuario')>Usuario</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Establecimiento</label>
                                <select name="establecimiento_id" class="form-select" required>
                                    <option value="">Seleccionar establecimiento</option>
                                    @foreach($establecimientos as $establecimiento)
                                        <option value="{{ $establecimiento->id }}" @selected(old('establecimiento_id') == $establecimiento->id)>{{ $establecimiento->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-das" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-das"><i class="bi bi-plus-lg me-1"></i>Crear usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Si al crear un usuario hubo errores, se vuelve a abrir el formulario con los datos escritos
        @if($errors->any() && old('formulario') === 'crear_usuario')
            bootstrap.Modal.getOrCreateInstance(document.getElementById('crearUsuario')).show();
        @endif

        document.querySelectorAll('.alert-success').forEach(function (alerta) {
            setTimeout(function () {
                bootstrap.Alert.getOrCreateInstance(alerta).close();
            }, 3500);
        });
    });
</script>
@include('partials.rut-formato')
</body>
</html>

