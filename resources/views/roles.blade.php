<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Roles - DAS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar {
            height: 60px;
        }

        .sidebar {
            width: 250px;
            min-height: calc(100vh - 60px);
            background: #212529;
        }

        .sidebar-title {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #ced4da;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #343a40;
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .content {
            min-height: calc(100vh - 60px);
        }

        .page-title {
            font-weight: 600;
            color: #212529;
        }

        .subtitle {
            font-size: 14px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .card-header {
            border-radius: 12px 12px 0 0 !important;
        }

        .btn {
            border-radius: 8px;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .user-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Estilos personalizados para las tarjetas de información y roles */
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .role-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
    </style>
</head>

<body>

<!-- NAVBAR SUPERIOR -->
<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold">DAS</span>

        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-md-block text-white">
                {{ Auth::user()->nombre }} {{ Auth::user()->apellido }}
            </div>

            <span class="badge bg-light text-primary">
                {{ Auth::user()->rol }}
            </span>

            <form method="POST" action="{{ url('/logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-light btn-sm px-3">
                    Salir
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar d-flex flex-column p-3 shadow">
        <div class="text-center text-white mb-4">
            <div class="user-icon mx-auto mb-2">
                {{ strtoupper(substr(Auth::user()->nombre, 0, 1)) }}
            </div>
            <div class="sidebar-title">DAS</div>
            <small class="text-secondary">Sistema de Administración</small>
        </div>

        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="bi bi-house me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('usuarios') }}" class="nav-link">
                    <i class="bi bi-people me-2"></i> Usuarios
                </a>
            </li>
            <li>
                <a href="/roles" class="nav-link active" aria-current="page">
                    <i class="bi bi-shield-check me-2"></i> Roles
                </a>
            </li>
            <li>
                <a href="/bitacora" class="nav-link">
                    <i class="bi bi-file-earmark-text me-2"></i> Bitácora
                </a>
            </li>
            <li>
                <a href="{{ route('perfil') }}" class="nav-link">
                    <i class="bi bi-person me-2"></i> Mi perfil
                </a>
            </li>
        </ul>

        <hr class="text-secondary">

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
            </button>
        </form>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="content flex-grow-1 p-4">
        <div class="container-fluid">

            <!-- Título y subtítulo -->
            <div class="mb-4">
                <h2 class="page-title mb-1">Gestión de Roles</h2>
                <p class="text-muted mb-0 subtitle">
                    Administra los permisos y responsabilidades de cada tipo de usuario dentro del sistema DAS.
                </p>
            </div>

            <!-- 3 Tarjetas Superiores (Seguridad, Organización, Control) -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-primary text-white">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Seguridad</h6>
                                <p class="text-muted mb-0 small">Restringe funciones sensibles únicamente a usuarios autorizados.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm h-100 p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-primary text-white">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Organización</h6>
                                <p class="text-muted mb-0 small">Cada usuario accede solo a las herramientas que necesita.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm h-100 p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-primary text-white">
                                <i class="bi bi-gear-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Control</h6>
                                <p class="text-muted mb-0 small">Facilita la administración sin modificar permisos individuales.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fila con las 2 Tablas: Roles del Sistema y Matriz de Permisos -->
            <div class="row g-4 mb-4">
                
                <!-- Tabla 1: Roles del sistema -->
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-semibold">Roles del sistema</h6>
                            <button class="btn btn-sm btn-outline-light d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#nuevoRolModal">
                                <i class="bi bi-plus-square"></i> Nuevo rol
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr class="text-secondary small">
                                            <th class="ps-4">Rol</th>
                                            <th class="text-center">Usuarios</th>
                                            <th>Permisos</th>
                                            <th>Estado</th>
                                            <th class="text-center pe-4">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Administrador -->
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="role-avatar bg-danger-subtle text-danger">
                                                        <i class="bi bi-shield-shaded"></i>
                                                    </div>
                                                    <span class="fw-semibold">Administrador</span>
                                                </div>
                                            </td>
                                            <td class="text-center fw-semibold">1</td>
                                            <td class="text-muted">Completo</td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    ● Activo
                                                </span>
                                            </td>
                                            <td class="text-center pe-4">
                                                <a href="#" class="btn btn-outline-secondary btn-sm px-2 py-1">
                                                    <i class="bi bi-eye text-primary me-1"></i>Ver
                                                </a>
                                            </td>
                                        </tr>
                                        <!-- Usuario -->
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="role-avatar bg-primary-subtle text-primary">
                                                        <i class="bi bi-person-fill"></i>
                                                    </div>
                                                    <span class="fw-semibold">Usuario</span>
                                                </div>
                                            </td>
                                            <td class="text-center fw-semibold">5</td>
                                            <td class="text-muted">Básico</td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    ● Activo
                                                </span>
                                            </td>
                                            <td class="text-center pe-4">
                                                <a href="#" class="btn btn-outline-secondary btn-sm px-2 py-1">
                                                    <i class="bi bi-eye text-primary me-1"></i>Ver
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0 p-3">
                            <small class="text-muted d-flex align-items-center gap-2">
                                <i class="bi bi-info-circle-fill text-primary"></i>
                                Los valores de usuarios pueden variar según los registros en la base de datos.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Tabla 2: Matriz de permisos -->
                <div class="col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white py-3">
                            <h6 class="mb-0 fw-semibold">Matriz de permisos</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr class="text-secondary small">
                                            <th class="ps-4">Acción</th>
                                            <th class="text-center">Administrador</th>
                                            <th class="text-center pe-4">Usuario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="ps-4 text-secondary">Ver Dashboard</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-secondary">Ver usuarios</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-secondary">Crear usuarios</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-secondary">Editar usuarios</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-secondary">Cambiar estado</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-secondary">Ver bitácora</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-secondary">Editar perfil</td>
                                            <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                            <td class="text-center pe-4"><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tarjeta Inferior Informativa -->
            <div class="card shadow-sm p-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="icon-box bg-primary text-white rounded-circle flex-shrink-0" style="width: 38px; height: 38px; font-size: 18px;">
                        <i class="bi bi-info-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">¿Por qué es importante?</h6>
                        <p class="text-muted mb-0 small leading-normal">
                            Los roles permiten mantener el orden y la seguridad en el sistema. Al separar las responsabilidades entre administradores y usuarios normales, se reducen errores accidentales y se protege la información del sistema. Además, si en el futuro se agregan nuevos cargos —como Supervisor o Auditor— bastará con crear un nuevo rol y asignarle los permisos correspondientes.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </main>

</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>