<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - DAS</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        .content-das{padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:0}

        .panel-das{background:#fff;border:1px solid #e3edf4;border-radius:12px;overflow:hidden}
        .panel-head{display:flex;align-items:center;gap:14px;padding:20px 24px;border-bottom:1px solid #eef3f7;background:#fbfdff}
        .panel-icono{width:44px;height:44px;flex-shrink:0;border-radius:12px;background:#e6f5fc;color:#087eb5;display:flex;align-items:center;justify-content:center;font-size:20px}
        .panel-title{margin:0;font-size:17px;font-weight:700;color:#263746}
        .panel-sub{margin:2px 0 0;font-size:13px;color:#718394}

        .form-label{font-size:13px;font-weight:600;color:#526675}
        .form-control{border-radius:8px;min-height:46px;border-color:#dbe6ee;font-size:15px}
        .form-control:focus{border-color:#168ac4;box-shadow:0 0 0 .2rem rgba(22,138,196,.15)}
        .input-group-text{background:#f4f8fc;border-color:#dbe6ee;color:#526675;font-weight:600;border-radius:0 8px 8px 0}
        .form-text{font-size:12.5px;color:#718394}

        .semaforo-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:24px}
        .semaforo-chip{display:flex;align-items:center;gap:12px;padding:14px 16px;border-radius:10px;background:#f8fafc;border:1px solid #eef3f7;border-left-width:4px}
        .semaforo-chip .bi{font-size:18px}
        .semaforo-chip strong{display:block;font-size:13.5px;color:#263746}
        .semaforo-chip small{display:block;font-size:12.5px;color:#718394}
        .chip-rojo{border-left-color:#dc3545}
        .chip-rojo .bi{color:#dc3545}
        .chip-amarillo{border-left-color:#ffc107}
        .chip-amarillo .bi{color:#d39e00}
        .chip-verde{border-left-color:#198754}
        .chip-verde .bi{color:#198754}

        .panel-pie{display:flex;justify-content:flex-end;padding:18px 24px;border-top:1px solid #eef3f7;background:#fbfdff}
        .btn-das{background:#168ac4;color:#fff;border:none;border-radius:8px;padding:10px 22px;font-weight:600}
        .btn-das:hover{background:#0875a9;color:#fff}
        .nota-ayuda{font-size:13px;color:#718394}

        .tabla-tipos{width:100%;border-collapse:collapse}
        .tabla-tipos th{font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#718394;font-weight:700;padding:10px 12px;border-bottom:1px solid #e3edf4;background:#fbfdff;text-align:left}
        .tabla-tipos td{padding:10px 12px;border-bottom:1px solid #eef3f7;font-size:13.5px;color:#263746;vertical-align:middle}
        .tabla-tipos tr:last-child td{border-bottom:none}
        .chip-estado{display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:700}
        .chip-estado.on{background:#e7f7ef;color:#157347}
        .chip-estado.off{background:#f1f3f5;color:#6c757d}

        @media(max-width:850px){
            .content-das{padding:18px}
            .semaforo-grid{grid-template-columns:1fr}
        }
    </style>
    @include('partials.das-estilos')
</head>
<body>

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <div class="mb-4">
            <h1 class="page-title">Configuración</h1>
            <p class="page-subtitle">
                Parámetros de evaluación del cumplimiento. Los cambios aplican al dashboard y a los reportes.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @php
            $umbralAmarillo = old('semaforo_umbral_amarillo', $valores['semaforo_umbral_amarillo'] ?? 50);
            $umbralVerde = old('semaforo_umbral_verde', $valores['semaforo_umbral_verde'] ?? 80);
            $correoActivo = old('alertas_correo_activo', $valores['alertas_correo_activo'] ?? '1') === '1';
            $destinatariosTexto = old('alertas_correo_destinatarios', $valores['alertas_correo_destinatarios'] ?? '');
        @endphp

        <form method="POST" action="{{ route('configuracion.update') }}">
            @csrf

            <section class="panel-das mb-4">
                <div class="panel-head">
                    <div class="panel-icono"><i class="bi bi-stoplights"></i></div>
                    <div>
                        <h2 class="panel-title">Umbrales del semáforo</h2>
                        <p class="panel-sub">Define desde qué porcentaje el cumplimiento cambia de color.</p>
                    </div>
                </div>

                <div class="p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="semaforo_umbral_amarillo" class="form-label">Umbral amarillo</label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control"
                                       id="semaforo_umbral_amarillo"
                                       name="semaforo_umbral_amarillo"
                                       min="1"
                                       max="99"
                                       value="{{ $umbralAmarillo }}"
                                       required>
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text mt-2">
                                Bajo este porcentaje el cumplimiento se marca en rojo. Desde aquí y hasta el umbral verde, queda en amarillo.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="semaforo_umbral_verde" class="form-label">Umbral verde</label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control"
                                       id="semaforo_umbral_verde"
                                       name="semaforo_umbral_verde"
                                       min="2"
                                       max="100"
                                       value="{{ $umbralVerde }}"
                                       required>
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text mt-2">
                                Desde este porcentaje el cumplimiento se considera adecuado.
                            </div>
                        </div>
                    </div>

                    <div class="semaforo-grid">
                        <div class="semaforo-chip chip-rojo">
                            <i class="bi bi-circle-fill"></i>
                            <div>
                                <strong>Rojo</strong>
                                <small>Menos de {{ $umbralAmarillo }}%</small>
                            </div>
                        </div>
                        <div class="semaforo-chip chip-amarillo">
                            <i class="bi bi-circle-fill"></i>
                            <div>
                                <strong>Amarillo</strong>
                                <small>Entre {{ $umbralAmarillo }}% y {{ max($umbralAmarillo, $umbralVerde - 1) }}%</small>
                            </div>
                        </div>
                        <div class="semaforo-chip chip-verde">
                            <i class="bi bi-circle-fill"></i>
                            <div>
                                <strong>Verde</strong>
                                <small>{{ $umbralVerde }}% o más</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel-pie">
                    <button type="submit" class="btn btn-das">
                        <i class="bi bi-save me-1"></i>Guardar cambios
                    </button>
                </div>
            </section>

            <section class="panel-das mb-4">
                <div class="panel-head">
                    <div class="panel-icono"><i class="bi bi-envelope-at"></i></div>
                    <div>
                        <h2 class="panel-title">Alertas por correo</h2>
                        <p class="panel-sub">Cada alerta nueva puede enviarse por correo a los responsables.</p>
                    </div>
                </div>

                <div class="p-4">
                    <div class="form-check form-switch mb-4">
                        <input type="hidden" name="alertas_correo_activo" value="0">
                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               id="alertas_correo_activo"
                               name="alertas_correo_activo"
                               value="1"
                               @checked($correoActivo)>
                        <label class="form-check-label" for="alertas_correo_activo">
                            Enviar las alertas por correo electrónico
                        </label>
                    </div>

                    <label for="alertas_correo_destinatarios" class="form-label">Destinatarios</label>
                    <input type="text"
                           class="form-control"
                           id="alertas_correo_destinatarios"
                           name="alertas_correo_destinatarios"
                           value="{{ $destinatariosTexto }}"
                           placeholder="jefe.programacion@das.cl, referente.rrhh@das.cl">
                    <div class="form-text mt-2">
                        Separa los correos con coma. Si lo dejas vacío, las alertas llegan al correo de los
                        administradores activos. El envío depende del servidor de correo configurado en el sistema
                        (variables MAIL_* del archivo .env).
                    </div>

                    <div class="form-text mt-3">
                        <i class="bi bi-info-circle me-1"></i>
                        La prueba usa los destinatarios ya guardados. Si no hay ninguno, se envía a los
                        administradores activos con correo registrado.
                    </div>
                </div>

                <div class="panel-pie gap-2">
                    <button type="submit" formaction="{{ route('configuracion.probar-correo') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-envelope-check me-1"></i>Enviar correo de prueba
                    </button>
                    <button type="submit" class="btn btn-das">
                        <i class="bi bi-save me-1"></i>Guardar cambios
                    </button>
                </div>
            </section>
        </form>

        <section class="panel-das mb-4">
            <div class="panel-head">
                <div class="panel-icono"><i class="bi bi-tags"></i></div>
                <div>
                    <h2 class="panel-title">Tipos de actividad</h2>
                    <p class="panel-sub">Clasifican las actividades del catálogo, la programación y las agendas.</p>
                </div>
                <span class="badge rounded-pill text-bg-light ms-auto border">
                    {{ $tipos->count() }} {{ $tipos->count() === 1 ? 'tipo' : 'tipos' }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="tabla-tipos">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Actividades</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tipos as $tipo)
                            <tr>
                                <td>
                                    <strong>{{ $tipo->nombre }}</strong>
                                    <div class="text-muted" style="font-size:12px">{{ $tipo->codigo }}</div>
                                </td>
                                <td>
                                    {{ $tipo->actividades_count }}
                                    {{ $tipo->actividades_count === 1 ? 'actividad' : 'actividades' }}
                                </td>
                                <td>
                                    <span class="chip-estado {{ $tipo->activo ? 'on' : 'off' }}">
                                        <i class="bi {{ $tipo->activo ? 'bi-check-circle-fill' : 'bi-dash-circle' }}"></i>
                                        {{ $tipo->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('configuracion.tipos.estado', $tipo) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm {{ $tipo->activo ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                            {{ $tipo->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Todavía no hay tipos de actividad registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-top p-4">
                <form method="POST" action="{{ route('configuracion.tipos.store') }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-9">
                        <label for="tipo_nombre" class="form-label">Nuevo tipo de actividad</label>
                        <input type="text"
                               class="form-control"
                               id="tipo_nombre"
                               name="nombre"
                               maxlength="80"
                               value="{{ old('nombre') }}"
                               placeholder="Ej: Visita domiciliaria"
                               required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-das w-100">
                            <i class="bi bi-plus-lg me-1"></i>Agregar
                        </button>
                    </div>
                </form>
                @error('nombre')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
                <div class="form-text mt-2">
                    El código interno se genera solo a partir del nombre. Un tipo con actividades asociadas
                    no se puede eliminar, solo desactivar.
                </div>
            </div>
        </section>

        <p class="nota-ayuda mb-0">
            <i class="bi bi-info-circle me-1"></i>
            El umbral verde debe ser mayor que el amarillo. Cada cambio queda registrado en la bitácora.
        </p>
    </main>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
