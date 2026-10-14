
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS - Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/das.css') }}" rel="stylesheet">

<style>
    body {
        background: #f5f8fc;
        font-family: Arial, sans-serif;
        color: #343a40;
    }

    .navbar-das {
        background: #126dcc;
        border-bottom: 1px solid #0e5fb5;
    }

    .navbar-das .navbar-brand {
        color: #fff;
        font-weight: 700;
    }

    .navbar-das .navbar-brand:hover {
        color: #eaf4ff;
    }

    .navbar-das .navbar-text,
    .navbar-das .nav-link {
        color: #fff;
    }

    .navbar-das .nav-link:hover {
        color: #d9ecff;
    }

    .navbar-das .btn-outline-primary {
        color: #fff;
        border-color: rgba(255,255,255,.65);
    }

    .navbar-das .btn-outline-primary:hover {
        background: #fff;
        color: #126dcc;
    }

    .sidebar {
        min-height: calc(100vh - 56px);
        background: #eaf4ff;
        border-right: 1px solid #cfe4fa;
        padding: 20px 12px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        margin-bottom: 5px;
        border-radius: 8px;
        text-decoration: none;
        color: #34516e;
        transition: .2s;
    }

    .sidebar a:hover {
        background: #d5eaff;
        color: #126dcc;
    }

    .sidebar a.active {
        background: #126dcc;
        color: #fff;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(18,109,204,.15);
    }

    .sidebar a i {
        font-size: 17px;
    }

    .main-content {
        padding: 30px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
    }

    .profile-photo-column {
        border-right: 1px solid #edf0f4;
    }

    .foto-perfil {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #e5f2ff;
        background: #eaf4ff;
    }

    .foto-inicial {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: #126dcc;
        font-size: 60px;
        font-weight: 600;
    }

    .foto-sidebar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #cfe4fa;
    }

    .profile-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 25px;
    }

    .profile-heading h4 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .settings-button {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #cfe4fa;
        border-radius: 10px;
        background: #eaf4ff;
        color: #126dcc;
        font-size: 21px;
        transition: .2s;
    }

    .settings-button:hover {
        background: #126dcc;
        color: #fff;
    }

    .dato-item {
        padding: 14px 16px;
        margin-bottom: 12px;
        background: #f8fafc;
        border: 1px solid #edf1f5;
        border-radius: 9px;
    }

    .dato-label {
        display: block;
        color: #788493;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .dato-valor {
        color: #273444;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .estado-activo {
        color: #198754;
        background: #dff5e8;
    }

    .estado-inactivo {
        color: #dc3545;
        background: #fde5e7;
    }

    .modal-content {
        border: none;
        border-radius: 12px;
    }

    @media (max-width: 767px) {
        .sidebar {
            min-height: auto;
            border-right: none;
            border-bottom: 1px solid #cfe4fa;
        }

        .main-content {
            padding: 18px;
        }

        .profile-photo-column {
            border-right: none;
            border-bottom: 1px solid #edf0f4;
            padding-bottom: 25px;
        }

        .foto-perfil {
            width: 145px;
            height: 145px;
        }
    }
</style>
</head>
<body>
    @php
        $usuarioActual = Auth::user();
        $nombreMostrar = $usuarioActual->nombre ?? $usuarioActual->name ?? 'Usuario';
        $correoMostrar = $usuarioActual->email ?? $usuarioActual->usuario ?? 'No registrado';
        $estadoActual = $usuarioActual->estado ?? null;
        $estaActivo = $estadoActual === 'Activo' || $estadoActual == 1;
    @endphp

    <!-- Barra superior -->
    <nav class="navbar navbar-das px-3">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-grid-1x2-fill me-2"></i>DAS
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted d-none d-sm-inline">
                {{ $nombreMostrar }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Salir
                </button>
            </form>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Menú lateral -->
            <aside class="col-md-3 col-lg-2 sidebar">
                <div class="text-center mb-4">
                    @if($usuarioActual->foto_perfil)
                        <img
                            src="{{ asset('storage/' . $usuarioActual->foto_perfil) }}"
                            alt="Foto de perfil"
                            class="foto-sidebar mb-2"
                        >
                    @else
                        <div class="foto-sidebar d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary mb-2">
                            <i class="bi bi-person-fill fs-5"></i>
                        </div>
                    @endif

                    <div class="fw-semibold">{{ $nombreMostrar }}</div>
                    <small class="text-muted">{{ $usuarioActual->rol ?? 'Usuario' }}</small>
                </div>

                <a href="/dashboard">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>

                <a href="/usuarios">
                    <i class="bi bi-people me-2"></i>Usuarios
                </a>

                <a href="/roles">
                    <i class="bi bi-shield-check me-2"></i>Roles
                </a>

                <a href="/bitacora">
                    <i class="bi bi-journal-text me-2"></i>Bitácora
                </a>

                <a href="{{ route('perfil') }}" class="active">
                    <i class="bi bi-person-circle me-2"></i>Mi perfil
                </a>
            </aside>

            <!-- Contenido principal -->
            <main class="col-md-9 col-lg-10 main-content">
                <div class="mb-4">
                    <h3 class="fw-bold mb-1">Mi perfil</h3>
                    <p class="text-muted mb-0">
                        Consulta y administra tu información personal.
                    </p>
                </div>

                <!-- Mensajes -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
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

                <!-- Perfil: foto a la izquierda y datos a la derecha -->
                <div class="profile-card">
                    <div class="row g-0">
                        <div class="col-md-4 col-lg-3 profile-photo-column p-4 text-center">
                            @if($usuarioActual->foto_perfil)
                                <img
                                    id="fotoPerfilActual"
                                    src="{{ asset('storage/' . $usuarioActual->foto_perfil) }}"
                                    alt="Foto de perfil"
                                    class="foto-perfil mb-3"
                                >
                            @else
                                <div
                                    id="contenedorInicial"
                                    class="foto-perfil foto-inicial mb-3"
                                >
                                    {{ strtoupper(substr($nombreMostrar, 0, 1)) }}
                                </div>

                                <img
                                    id="fotoPerfilActual"
                                    src=""
                                    alt="Vista previa"
                                    class="foto-perfil mb-3 d-none"
                                >
                            @endif

                            <h5 class="fw-bold mb-1">{{ $nombreMostrar }}</h5>
                            <p class="text-muted small mb-0">
                                {{ $usuarioActual->rol ?? 'Usuario' }}
                            </p>

                            <p class="text-muted small mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Para cambiar tu foto, utiliza el engranaje de edición.
                            </p>
                        </div>

                        <div class="col-md-8 col-lg-9 p-4 p-lg-5">
                            <div class="profile-heading">
                                <div>
                                    <h4>Información personal</h4>
                                    <p class="text-muted mb-0">
                                        Datos registrados en el sistema DAS.
                                    </p>
                                </div>

                                <!-- Engranaje para editar datos y foto -->
                                <button
                                    type="button"
                                    class="settings-button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarPerfil"
                                    title="Editar perfil"
                                    aria-label="Editar perfil"
                                >
                                    <i class="bi bi-gear-fill"></i>
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="dato-item">
                                        <span class="dato-label">
                                            <i class="bi bi-person me-1"></i>Nombre
                                        </span>
                                        <div class="dato-valor">{{ $nombreMostrar }}</div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="dato-item">
                                        <span class="dato-label">
                                            <i class="bi bi-person-vcard me-1"></i>Apellido
                                        </span>
                                        <div class="dato-valor">
                                            {{ $usuarioActual->apellido ?? 'No registrado' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="dato-item">
                                        <span class="dato-label">
                                            <i class="bi bi-card-text me-1"></i>RUT
                                        </span>
                                        <div class="dato-valor">
                                            {{ $usuarioActual->rut ?? 'No registrado' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="dato-item">
                                        <span class="dato-label">
                                            <i class="bi bi-envelope me-1"></i>Correo o usuario
                                        </span>
                                        <div class="dato-valor">{{ $correoMostrar }}</div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="dato-item">
                                        <span class="dato-label">
                                            <i class="bi bi-shield-check me-1"></i>Rol
                                        </span>
                                        <div class="dato-valor">
                                            {{ $usuarioActual->rol ?? 'No asignado' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="dato-item">
                                        <span class="dato-label">
                                            <i class="bi bi-circle-half me-1"></i>Estado
                                        </span>
                                        <div class="dato-valor">
                                            @if($estaActivo)
                                                <span class="badge estado-activo">Activo</span>
                                            @else
                                                <span class="badge estado-inactivo">Inactivo</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal para editar datos y foto -->
    <div class="modal fade" id="modalEditarPerfil" tabindex="-1" aria-labelledby="tituloEditarPerfil" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow">
                <form
                    action="{{ route('perfil.actualizar') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="tituloEditarPerfil">
                            <i class="bi bi-gear-fill me-2 text-primary"></i>Editar perfil
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Cambiar foto desde el modal -->
                        <div class="text-center mb-4">
                            @if($usuarioActual->foto_perfil)
                                <img
                                    id="previewFotoModal"
                                    src="{{ asset('storage/' . $usuarioActual->foto_perfil) }}"
                                    alt="Vista previa de la foto"
                                    class="foto-perfil mb-3"
                                >
                            @else
                                <div
                                    id="inicialModal"
                                    class="foto-perfil foto-inicial mb-3"
                                >
                                    {{ strtoupper(substr($nombreMostrar, 0, 1)) }}
                                </div>

                                <img
                                    id="previewFotoModal"
                                    src=""
                                    alt="Vista previa de la foto"
                                    class="foto-perfil mb-3 d-none"
                                >
                            @endif

                            <div>
                                <label for="foto" class="form-label fw-semibold">
                                    Cambiar foto de perfil
                                </label>

                                <input
                                    type="file"
                                    name="foto"
                                    id="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png"
                                >

                                <small class="text-muted">
                                    JPG o PNG. Máximo 2 MB. Si no seleccionas una imagen, se conservará la actual.
                                </small>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input
                                    type="text"
                                    name="nombre"
                                    id="nombre"
                                    class="form-control"
                                    value="{{ old('nombre', $usuarioActual->nombre ?? $usuarioActual->name ?? '') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="apellido" class="form-label">Apellido</label>
                                <input
                                    type="text"
                                    name="apellido"
                                    id="apellido"
                                    class="form-control"
                                    value="{{ old('apellido', $usuarioActual->apellido ?? '') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="rut" class="form-label">RUT</label>
                                <input
                                    type="text"
                                    name="rut"
                                    id="rut"
                                    class="form-control"
                                    value="{{ old('rut', $usuarioActual->rut ?? '') }}"
                                    required
                                >
                            </div>

                            @if(isset($usuarioActual->email))
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Correo electrónico</label>
                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        class="form-control"
                                        value="{{ old('email', $usuarioActual->email) }}"
                                        required
                                    >
                                </div>
                            @else
                                <div class="col-md-6 mb-3">
                                    <label for="usuario" class="form-label">Usuario</label>
                                    <input
                                        type="text"
                                        name="usuario"
                                        id="usuario"
                                        class="form-control"
                                        value="{{ old('usuario', $usuarioActual->usuario ?? '') }}"
                                        required
                                    >
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const inputFoto = document.getElementById('foto');

        if (inputFoto) {
            inputFoto.addEventListener('change', function () {
                const archivo = this.files[0];

                if (!archivo) return;

                if (!['image/jpeg', 'image/png'].includes(archivo.type)) {
                    alert('Selecciona una imagen JPG o PNG.');
                    this.value = '';
                    return;
                }

                if (archivo.size > 2 * 1024 * 1024) {
                    alert('La imagen no puede superar los 2 MB.');
                    this.value = '';
                    return;
                }

                const urlTemporal = URL.createObjectURL(archivo);
                const previewModal = document.getElementById('previewFotoModal');
                const inicialModal = document.getElementById('inicialModal');
                const fotoPerfilActual = document.getElementById('fotoPerfilActual');
                const contenedorInicial = document.getElementById('contenedorInicial');

                previewModal.src = urlTemporal;
                previewModal.classList.remove('d-none');

                if (inicialModal) {
                    inicialModal.classList.add('d-none');
                }

                if (fotoPerfilActual) {
                    fotoPerfilActual.src = urlTemporal;
                    fotoPerfilActual.classList.remove('d-none');
                }

                if (contenedorInicial) {
                    contenedorInicial.classList.add('d-none');
                }
            });
        }

        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alerta => {
                bootstrap.Alert.getOrCreateInstance(alerta).close();
            });
        }, 3000);
    </script>
</body>
</html>
