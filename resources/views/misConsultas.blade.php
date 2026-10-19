<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS Talcahuano - Mis Consultas Asignadas</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-bg: #0c1427;
            --sidebar-active-bg: #16243d;
            --sidebar-text: #c7d2e3;
            --sidebar-muted: #4f6385;
            --sidebar-icon: #8da2c0;
            --accent-green: #00d394;
            --badge-red: #e52538;
        }

        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar-container {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            padding: 1.5rem 0.85rem 1.25rem 0.85rem;
            user-select: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-header-title {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--sidebar-muted);
            letter-spacing: 0.08em;
            padding-left: 0.75rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            color: var(--sidebar-text);
            font-size: 0.92rem;
            font-weight: 500;
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            margin-bottom: 0.2rem;
            transition: all 0.18s ease-in-out;
            text-decoration: none;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.15rem;
            color: var(--sidebar-icon);
            transition: color 0.18s ease-in-out;
        }

        .sidebar-nav .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.04);
        }

        .sidebar-nav .nav-link.active {
            background-color: var(--sidebar-active-bg);
            color: var(--accent-green);
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active i {
            color: var(--accent-green);
        }

        .badge-counter {
            background-color: var(--badge-red);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            margin: 1.25rem 0.5rem;
        }

        .main-content {
            flex-grow: 1;
            padding: 2rem;
            overflow-y: auto;
            max-height: 100vh;
        }
    </style>
</head>
<body class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar-container">
        <div>
            <!-- SECCIÓN GENERAL -->
            <div class="sidebar-section">
                <span class="sidebar-header-title">GENERAL</span>
                <ul class="nav flex-column sidebar-nav">
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="bi bi-grid me-3"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="bi bi-clipboard-check me-3"></i>
                            <span>Mis Consultas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="bi bi-calendar-event me-3"></i>
                            <span>Mi Programación</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="bi bi-graph-up-arrow me-3"></i>
                            <span>Mi Cumplimiento</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-bell me-3"></i>
                                <span>Mis Alertas</span>
                            </div>
                            <span class="badge-counter">{{ $metricas['urgentes'] ?? 3 }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <hr class="sidebar-divider">

            <!-- SECCIÓN GESTIÓN -->
            <div class="sidebar-section">
                <span class="sidebar-header-title">GESTIÓN</span>
                <ul class="nav flex-column sidebar-nav">
                    <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-people me-3"></i><span>Profesionales</span></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-hospital me-3"></i><span>Establecimientos</span></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-file-earmark-bar-graph me-3"></i><span>Reportes</span></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear me-3"></i><span>Administración</span></a></li>
                </ul>
            </div>
        </div>

        <!-- PIE CON EL USUARIO DINÁMICO (EJ: JUAN PÉREZ) -->
        <div class="sidebar-footer">
            <hr class="sidebar-divider mb-3">
            <div class="d-flex align-items-center justify-content-between px-2">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <i class="bi bi-person-circle fs-3 text-secondary"></i>
                    <div class="text-truncate">
                        <!-- Nombre del usuario con sesión activa -->
                        <span class="d-block fw-semibold text-white text-truncate" style="font-size: 0.92rem;">
                            {{ $usuarioActual->name ?? 'Juan Pérez' }}
                        </span>
                        <!-- Rol o perfil del usuario -->
                        <span class="d-block text-muted" style="font-size: 0.78rem;">
                            {{ $usuarioActual->role ?? 'Programador DAS' }}
                        </span>
                    </div>
                </div>
                
                <form action="#" method="POST" class="m-0">
                    <button type="button" class="btn btn-link p-0 text-secondary text-decoration-none" title="Cerrar sesión">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ÁREA DE CONTENIDO -->
    <main class="main-content">
        <!-- Título y bienvenida contextual al usuario -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="bi bi-chat-left-text-fill text-primary me-2"></i> Mis Consultas Asignadas
                </h3>
                <p class="text-muted small mb-0">
                    Mostrando únicamente los requerimientos dirigidos a <strong>{{ $usuarioActual->name ?? 'Juan Pérez' }}</strong>.
                </p>
            </div>
            <div>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                    <i class="bi bi-person-check-fill text-success me-1"></i> Asignado a mí
                </span>
            </div>
        </div>

        <!-- Métricas Rápidas calculadas para este usuario -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm border-start border-primary border-4 p-3">
                    <span class="text-muted small fw-semibold text-uppercase">Pendientes</span>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <h4 class="fw-bold mb-0 text-primary">{{ $metricas['pendientes'] ?? 2 }}</h4>
                        <span class="badge bg-primary-subtle text-primary rounded-circle p-2"><i class="bi bi-clock-history"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm border-start border-warning border-4 p-3">
                    <span class="text-muted small fw-semibold text-uppercase">En Revisión</span>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <h4 class="fw-bold mb-0 text-warning">{{ $metricas['en_revision'] ?? 1 }}</h4>
                        <span class="badge bg-warning-subtle text-warning rounded-circle p-2"><i class="bi bi-arrow-repeat"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm border-start border-danger border-4 p-3">
                    <span class="text-muted small fw-semibold text-uppercase">Urgentes</span>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <h4 class="fw-bold mb-0 text-danger">{{ $metricas['urgentes'] ?? 1 }}</h4>
                        <span class="badge bg-danger-subtle text-danger rounded-circle p-2"><i class="bi bi-exclamation-triangle"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm border-start border-success border-4 p-3">
                    <span class="text-muted small fw-semibold text-uppercase">Resueltas</span>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <h4 class="fw-bold mb-0 text-success">{{ $metricas['resueltas'] ?? 14 }}</h4>
                        <span class="badge bg-success-subtle text-success rounded-circle p-2"><i class="bi bi-check2-circle"></i></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla con Consultas Asignadas -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 border-bottom">
                <form method="GET" action="#" class="row g-2 align-items-center">
                    <div class="col-md-7">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="buscar" class="form-control bg-light border-start-0" placeholder="Buscar en mis consultas asignadas...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">Todos mis estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en_revision">En Revisión</option>
                            <option value="resuelta">Resuelta</option>
                        </select>
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                            <i class="bi bi-funnel me-1"></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th scope="col" style="width: 15%;">Código / Prioridad</th>
                            <th scope="col" style="width: 25%;">Establecimiento / Solicitante</th>
                            <th scope="col" style="width: 35%;">Asunto y Requerimiento</th>
                            <th scope="col" style="width: 15%;">Fecha Ingreso</th>
                            <th scope="col" style="width: 10%;" class="text-end pe-3">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <tr class="table-danger-subtle">
                            <td>
                                <span class="fw-bold d-block text-dark">#REQ-1042</span>
                                <span class="badge bg-danger text-uppercase">Alta</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">CESFAM San Vicente</span>
                                <small class="d-block text-muted">Solicitado por: Dr. M. Soto</small>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark d-block">Ajuste de cupos médicos</span>
                                <span class="text-muted text-truncate d-inline-block" style="max-width: 340px;">
                                    Asignado para revisión de reprogramación de bloques vespertinos.
                                </span>
                            </td>
                            <td>
                                <div>16/10/2026</div>
                                <small class="text-muted">Hace 25 min</small>
                            </td>
                            <td class="text-end pe-3">
                                <button class="btn btn-sm btn-primary">Atender</button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <span class="fw-bold d-block text-dark">#REQ-1039</span>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle text-uppercase">Media</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">CECOSF Los Cerros</span>
                                <small class="d-block text-muted">Solicitado por: Enf. C. Valenzuela</small>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark d-block">Validación Odontología</span>
                                <span class="text-muted text-truncate d-inline-block" style="max-width: 340px;">
                                    Confirmar las horas del jueves asignadas a este profesional.
                                </span>
                            </td>
                            <td>
                                <div>15/10/2026</div>
                                <small class="text-muted">Ayer</small>
                            </td>
                            <td class="text-end pe-3">
                                <button class="btn btn-sm btn-outline-primary">Ver</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>