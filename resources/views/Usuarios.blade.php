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
        .consulta-item{display:block;margin-bottom:4px;color:#405666}
        .modal-content{border:none;border-radius:12px}
        .modal-header,.modal-footer{border:none}
        .modal-header{padding-bottom:5px}
        .modal-body{padding:20px 24px}
        .modal-footer{padding-top:5px}
        .acciones{display:flex;gap:6px;flex-wrap:wrap;min-width:240px}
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
                                <td>{{ $u->establecimientoAsignado?->nombre ?? $u->establecimiento ?? 'Sin establecimiento' }}</td>
<td>
    @forelse($consultasUsuario as $consulta)
        <span class="consulta-item">
            {{ $consulta->nombre ?? 'Consulta sin nombre' }}
        </span>
    @empty
        <span class="text-secondary">Sin consultas asignadas</span>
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
                                            <button type="button" class="btn btn-sm btn-das"
                                                data-bs-toggle="modal" data-bs-target="#agregarConsulta{{ $u->id }}">
                                                <i class="bi bi-plus-lg"></i> Consulta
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
                            <input type="hidden" name="estado" value="{{ (int) $u->estado }}">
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

        <div class="modal fade" id="agregarConsulta{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('consultas.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="usuario_id" value="{{ $u->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title">Agregar consulta a {{ $u->nombre }} {{ $u->apellido }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nombre de la consulta</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej. Atención Primaria" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Meta mensual</label>
                                <input type="number" name="meta_mensual" class="form-control" min="0" value="0" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Realizadas</label>
                                <input type="number" name="realizadas" class="form-control" min="0" value="0" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-das" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-das"><i class="bi bi-plus-lg me-1"></i>Asignar consulta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="quitarConsulta{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('consultas.quitar', $u->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title">Quitar consulta de {{ $u->nombre }} {{ $u->apellido }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Selecciona la consulta que deseas quitar</label>
                            <select name="consulta_id" class="form-select" required>
                                <option value="">Seleccionar consulta</option>
                                @foreach($consultas->where('usuario_id', $u->id) as $consulta)
                                    <option value="{{ $consulta->id }}">{{ $consulta->nombre }}</option>
                                @endforeach
                            </select>
                            <p class="text-secondary mt-3 mb-0">
                                La consulta seleccionada se eliminará de este usuario.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-das" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>Quitar consulta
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


