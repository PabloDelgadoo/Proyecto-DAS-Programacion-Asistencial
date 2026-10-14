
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
        .modal-content {
    border: none;
    border-radius: 10px;
    overflow: hidden;
}

.modal-header,
.modal-footer {
    min-height: auto;
}

.modal-title {
    font-size: 17px;
}

.modal-body .form-label {
    margin-bottom: 4px;
    font-size: 13px;
}

.form-control-clean {
    min-height: 36px;
    padding: 6px 10px;
    font-size: 13px;
    border-radius: 6px;
}

.modal-footer .btn {
    padding: 7px 12px;
    font-size: 13px;
}

@media (max-width: 576px) {
    .modal-body {
        padding: 12px !important;
    }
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
    <aside class="sidebar-das">
        <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="{{ route('usuarios') }}" class="active"><i class="bi bi-people me-2"></i>Usuarios</a>
        <a href="{{ route('roles') }}"><i class="bi bi-shield-lock me-2"></i>Roles</a>
        <a href="{{ route('bitacora') }}"><i class="bi bi-journal-text me-2"></i>Bitácora</a>
        <a href="{{ route('perfil') }}"><i class="bi bi-person me-2"></i>Mi perfil</a>
        <a href="/asignacion-horas"><i class="bi bi-journal-text me-2"></i>Asignación de Horas</a>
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

        @if($esAdmin)
            <section class="mb-4">
                <h2 class="section-title"><i class="bi bi-person-plus me-2"></i>Crear usuario</h2>
                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label">RUT</label>
                            <input type="text" name="rut" class="form-control" value="{{ old('rut') }}" required>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" class="form-control" value="{{ old('usuario') }}" required>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Rol</label>
                            <select name="rol" class="form-select" required>
                                <option value="">Seleccionar rol</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Usuario">Usuario</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-5">
                            <label class="form-label">Establecimiento</label>
                            <select name="establecimiento_id" class="form-select" required>
                                <option value="">Seleccionar establecimiento</option>
                                @foreach($establecimientos as $establecimiento)
                                    <option value="{{ $establecimiento->id }}">{{ $establecimiento->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-das w-100">
                                <i class="bi bi-plus-lg me-1"></i>Crear usuario
                            </button>
                        </div>
                    </div>
                </form>
            </section>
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
                                <th>Acciones</th>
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
                <input type="text" id="nombre{{ $u->id }}" name="nombre" class="form-control form-control-clean" value="{{ $u->nombre }}" placeholder="Ej. Juan" autocomplete="given-name" required>
            </div>
            <div class="col-md-6">
                <label for="apellido{{ $u->id }}" class="form-label">Apellido</label>
                <input type="text" id="apellido{{ $u->id }}" name="apellido" class="form-control form-control-clean" value="{{ $u->apellido }}" placeholder="Ej. Pérez" autocomplete="family-name" required>
            </div>
            <div class="col-md-6">
                <label for="rut{{ $u->id }}" class="form-label">RUT</label>
                <input type="text" id="rut{{ $u->id }}" name="rut" class="form-control form-control-clean" value="{{ $u->rut }}" placeholder="12345678-5" required>
            </div>
            <div class="col-md-6">
                <label for="usuario{{ $u->id }}" class="form-label">Nombre de usuario</label>
                <input type="text" id="usuario{{ $u->id }}" name="usuario" class="form-control form-control-clean" value="{{ $u->usuario }}" placeholder="Ej. jperez" autocomplete="username" required>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.alert-success').forEach(function (alerta) {
            setTimeout(function () {
                bootstrap.Alert.getOrCreateInstance(alerta).close();
            }, 3500);
        });
    });
</script>
</body>
</html>

