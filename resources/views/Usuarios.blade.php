<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS - Usuarios</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/das.css') }}" rel="stylesheet">
    <style>
        body{margin:0;background:#f4f8fc;color:#263746;font-family:Arial,sans-serif}
        .user-photo{width:38px;height:38px;border-radius:50%;object-fit:cover}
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
        .asignacion-item{display:block;margin-bottom:4px;color:#405666;font-size:13px}
        .asignacion-item .bi{color:#8aa1b1;margin-right:4px}
        .asignacion-periodo{display:inline-block;margin-left:4px;padding:1px 7px;border-radius:999px;background:#eaf5fb;color:#087eb5;font-size:11.5px;font-weight:600}
        .modal-content{border:none;border-radius:12px}
        .modal-header,.modal-footer{border:none}
        .modal-header{padding-bottom:5px}
        .modal-body{padding:20px 24px}
        .modal-footer{padding-top:5px}
        .acciones{display:flex;gap:6px;flex-wrap:wrap;justify-content:center;min-width:230px}
        .filtros-usuarios{background:#fff;border:1px solid #e3edf4;border-radius:12px;padding:16px 18px;margin-bottom:18px}
        @media(max-width:850px){
            .content-das{padding:18px}
        }
    </style>
    @include('partials.das-estilos')
</head>
<body>
@php
    $esAdmin = Auth::user()?->rol === 'Administrador';
    $usuarios = $usuarios ?? collect();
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

            {{-- Buscador y filtro por establecimiento --}}
            <form method="GET" action="{{ route('usuarios') }}" class="filtros-usuarios row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-secondary mb-1">Buscar por nombre</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}"
                               placeholder="Ej. Juan Pérez" maxlength="100">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-secondary mb-1">Establecimiento</label>
                    <select name="establecimiento_id" class="form-select">
                        <option value="">Todos los establecimientos</option>
                        @foreach($establecimientos as $establecimiento)
                            <option value="{{ $establecimiento->id }}" @selected(request('establecimiento_id') == $establecimiento->id)>
                                {{ $establecimiento->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-das flex-grow-1"><i class="bi bi-funnel me-1"></i>Filtrar</button>
                    @if($hayFiltros ?? false)
                        <a href="{{ route('usuarios') }}" class="btn btn-light-das" title="Quitar filtros"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>

            <p class="small text-secondary mb-2">
                {{ $usuarios->count() }} {{ $usuarios->count() === 1 ? 'usuario encontrado' : 'usuarios encontrados' }}
            </p>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>RUT</th>
                            <th>Cuenta</th>
                            <th>Rol</th>
                            <th>Establecimiento</th>
                            <th>Asignaciones</th>
                            <th>Estado</th>
                            @if($esAdmin)
                                <th class="text-center">Acciones</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $u)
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
                                <td>{{ $u->establecimientoAsignado?->nombre ?? $u->establecimiento ?? 'Sin establecimiento' }}</td>
<td>
    @foreach($u->asignacionesHoras as $asignacion)
        <span class="asignacion-item">
            <i class="bi bi-clock-history"></i>{{ $asignacion->actividad?->nombre ?? 'Sin tarea asignada' }}
            <span class="asignacion-periodo">{{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}</span>
        </span>
    @endforeach
    @foreach($u->consultas as $consulta)
        <span class="asignacion-item">
            <i class="bi bi-clipboard-check"></i>{{ $consulta->nombre ?? 'Consulta sin nombre' }}
        </span>
    @endforeach
    @if($u->asignacionesHoras->isEmpty() && $u->consultas->isEmpty())
        <span class="text-secondary">Sin asignaciones</span>
    @endif
</td>
                                <td>
                                    @if((int)$u->estado === 1)
                                        <span class="estado-activo">● Activo</span>
                                    @else
                                        <span class="estado-inactivo">● Inactivo</span>
                                    @endif
                                </td>
                                @if($esAdmin)
                                    <td class="text-center">
                                        <div class="acciones">
                                            <button type="button" class="btn btn-sm btn-light-das"
                                                data-bs-toggle="modal" data-bs-target="#editarUsuario{{ $u->id }}">
                                                <i class="bi bi-pencil"></i> Editar
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal" data-bs-target="#quitarTarea{{ $u->id }}">
                                                <i class="bi bi-trash3"></i> Quitar tarea
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $esAdmin ? 8 : 7 }}" class="text-center py-4">
                                    {{ ($hayFiltros ?? false) ? 'No hay usuarios que coincidan con la búsqueda.' : 'No hay usuarios registrados.' }}
                                </td>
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
        <div class="modal fade" id="editarUsuario{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('usuarios.actualizar', $u->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Editar usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="{{ $u->nombre }}" maxlength="50" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Apellido</label>
                                <input type="text" name="apellido" class="form-control" value="{{ $u->apellido }}" maxlength="50" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">RUT</label>
                                <input type="text" name="rut" class="form-control" value="{{ $u->rut }}" maxlength="12" placeholder="12.345.678-9" data-rut required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" name="usuario" class="form-control" value="{{ $u->usuario }}" maxlength="30" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="email" class="form-control" value="{{ $u->email }}" maxlength="100">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rol</label>
                                <select name="rol" class="form-select" required>
                                    <option value="Administrador" {{ $u->rol === 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                    <option value="Usuario" {{ $u->rol === 'Usuario' ? 'selected' : '' }}>Usuario</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Establecimiento</label>
                                <select name="establecimiento_id" class="form-select">
                                    <option value="">Sin establecimiento</option>
                                    @foreach($establecimientos as $establecimiento)
                                        <option value="{{ $establecimiento->id }}"
                                            {{ (string)$u->establecimiento_id === (string)$establecimiento->id ? 'selected' : '' }}>
                                            {{ $establecimiento->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Estado</label>
                                <select name="estado" class="form-select" required>
                                    <option value="1" {{ (int)$u->estado === 1 ? 'selected' : '' }}>Activo</option>
                                    <option value="0" {{ (int)$u->estado === 0 ? 'selected' : '' }}>Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-das" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-das">Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="quitarTarea{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('asignacion-horas.destroy', $u->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title">Quitar tarea de {{ $u->nombre }} {{ $u->apellido }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Selecciona la tarea que deseas quitar</label>
                            <select name="asignacion_id" class="form-select" required>
                                <option value="">Seleccionar tarea</option>
                                @foreach($u->asignacionesHoras as $asignacion)
                                    <option value="{{ $asignacion->id }}">
                                        {{ $asignacion->actividad?->nombre ?? 'Sin tarea asignada' }} ({{ $asignacion->mes }}/{{ $asignacion->anio }})
                                    </option>
                                @endforeach
                            </select>
                            @if($u->asignacionesHoras->isEmpty())
                                <div class="alert alert-light border mt-3 mb-0 small text-secondary">
                                    <i class="bi bi-info-circle me-1"></i> Este usuario no tiene tareas asignadas.
                                </div>
                            @else
                                <p class="text-secondary mt-3 mb-0">
                                    La tarea seleccionada se eliminará de forma permanente.
                                </p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-das" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger" @disabled($u->asignacionesHoras->isEmpty())>
                                <i class="bi bi-trash3 me-1"></i>Quitar tarea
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

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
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


