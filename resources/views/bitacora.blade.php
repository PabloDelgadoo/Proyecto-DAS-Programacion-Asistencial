<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Bitácora del Sistema - DAS</title>
</head>
<body class="bg-light">

    <!-- BARRA SUPERIOR -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-light btn-sm" id="toggleSidebar" type="button">☰ Menú</button>
                <span class="navbar-brand mb-0 h1">DAS - Bitácora</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">{{ Auth::user()->nombre ?? 'Usuario' }}</span>
                <form method="POST" action="/logout" class="m-0">
                    @csrf
                    <button class="btn btn-light btn-sm">Salir</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- CONTENEDOR PRINCIPAL -->
    <div class="d-flex flex-nowrap" style="min-height: calc(100vh - 56px);">

        <!-- SIDEBAR -->
        <div id="sidebarMenu" class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 250px; transition: all 0.3s ease;">
            <ul class="nav nav-pills flex-column mb-auto mt-2">
                <li class="nav-item"><a href="/dashboard" class="nav-link text-white">Dashboard</a></li>
                <li><a href="/usuarios" class="nav-link text-white">Usuario</a></li>
                <li><a href="/roles" class="nav-link text-white">Roles</a></li>
                <li><a href="/bitacora" class="nav-link active">Bitácora</a></li>
                <li><a href="/perfil" class="nav-link text-white">Mi perfil</a></li>
            </ul>
        </div>

        <!-- CONTENIDO DE LA BITÁCORA -->
        <div class="w-100 p-4" style="overflow-y: auto;">
            <div class="container-fluid">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">📜 Registro de Actividad y Usuarios</h5>
                        <span class="badge bg-primary">Sistema Activo</span>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">A continuación se muestra el registro histórico de usuarios y datos ingresados en el sistema.</p>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>RUT</th>
                                        <th>Usuario (Alias)</th>
                                        <th>Rol asignado</th>
                                        <th>Fecha de Registro</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($usuarios as $u)
                                        <tr>
                                            <td>{{ $u->id }}</td>
                                            <td>{{ $u->nombre }}</td>
                                            <td>{{ $u->apellido }}</td>
                                            <td>{{ $u->rut }}</td>
                                            <td><code>{{ $u->usuario }}</code></td>
                                            <td>
                                                <span class="badge {{ $u->rol === 'Administrador' ? 'bg-danger' : 'bg-success' }}">
                                                    {{ $u->rol }}
                                                </span>
                                            </td>
                                            <td>{{ $u->created_at }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT PARA EL BOTÓN DE OCULTAR SIDEBAR -->
    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function () {
            const sidebar = document.getElementById('sidebarMenu');
            sidebar.style.display = (sidebar.style.display === 'none') ? 'block' : 'none';
        });
    </script>
</body>
</html>
