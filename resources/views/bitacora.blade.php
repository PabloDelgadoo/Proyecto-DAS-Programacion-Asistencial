<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Bitácora del Sistema - DAS</title>
    @include('partials.das-estilos')
</head>
<body>

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

        <!-- CONTENIDO DE LA BITÁCORA -->
        <div class="ds-main p-4" style="overflow-y: auto;">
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

</body>
</html>
