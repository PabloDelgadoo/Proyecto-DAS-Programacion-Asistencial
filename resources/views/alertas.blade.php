<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas - DAS</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        .content-das{padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:0}
        .page-icono{width:48px;height:48px;flex-shrink:0;border-radius:13px;background:#e6f5fc;color:#087eb5;display:flex;align-items:center;justify-content:center;font-size:22px}

        .btn-das{background:#168ac4;color:#fff;border:none;border-radius:8px;padding:10px 20px;font-weight:600}
        .btn-das:hover{background:#0875a9;color:#fff}

        /* Resumen */
        .resumen-card{background:#fff;border:1px solid #e3edf4;border-radius:12px;padding:16px 18px;display:flex;align-items:center;gap:14px;height:100%}
        .resumen-icono{width:44px;height:44px;flex-shrink:0;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px}
        .resumen-azul{background:#e6f5fc;color:#087eb5}
        .resumen-verde{background:#e4f5eb;color:#187545}
        .resumen-gris{background:#eef2f6;color:#526675}
        .resumen-valor{font-size:23px;font-weight:700;line-height:1.1;color:#263746}
        .resumen-label{font-size:13px;color:#718394}

        .aviso-info{display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:10px;background:#eef7fc;border:1px solid #d9ecf7;color:#375467;font-size:13px}
        .aviso-info .bi{color:#087eb5;font-size:16px;margin-top:1px}

        /* Reglas */
        .regla-card{background:#fff;border:1px solid #e3edf4;border-left:4px solid #cbd5e1;border-radius:12px;padding:20px 22px;margin-bottom:14px;transition:box-shadow .2s}
        .regla-card:hover{box-shadow:0 6px 18px rgba(15,23,42,.06)}
        .regla-card.activa{border-left-color:#00bfa5}
        .regla-card.inactiva{background:#fcfdfe}
        .regla-card.inactiva .regla-titulo{color:#526675}

        .regla-icono{width:42px;height:42px;flex-shrink:0;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:19px}
        .tono-azul{background:#e6f5fc;color:#087eb5}
        .tono-ambar{background:#fff4dc;color:#946200}
        .tono-rojo{background:#fdecec;color:#b42318}
        .tono-gris{background:#eef2f6;color:#526675}

        .regla-titulo{margin:0 0 3px;font-size:16px;font-weight:700;color:#263746}
        .regla-desc{margin:0;font-size:13px;color:#718394;max-width:75ch}
        .regla-card .badge{font-size:11.5px;font-weight:600;padding:.38em .65em;border-radius:999px;vertical-align:middle}
        .regla-switch{margin:0;padding-left:3.2em}
        .regla-switch .form-check-label{font-size:13px;color:#526675}
        .regla-switch .form-check-input{cursor:pointer}

        .regla-parametros{display:flex;flex-wrap:wrap;align-items:flex-end;gap:14px;margin-top:16px;padding:14px 16px;background:#f8fafc;border:1px solid #eef3f7;border-radius:10px}
        .parametro-campo{flex:0 1 280px;min-width:190px}
        .parametro-campo .form-label{font-size:12.5px;font-weight:600;color:#526675;margin-bottom:5px}
        .regla-parametros .form-control{min-height:40px;border-radius:7px;border-color:#dbe6ee;background:#fff}
        .regla-parametros .form-control:focus{border-color:#168ac4;box-shadow:0 0 0 .2rem rgba(22,138,196,.15)}
        .parametro-vacio{flex:1 1 260px;margin:0;font-size:13px;color:#718394}
        .btn-guardar{background:#e8f5fc;color:#087eb5;border:none;border-radius:7px;padding:9px 18px;font-weight:600;white-space:nowrap}
        .btn-guardar:hover{background:#d5edf9;color:#075f88}

        .nota-ayuda{font-size:13px;color:#718394}

        /* Historial de alertas generadas */
        .historial-panel{background:#fff;border:1px solid #e3edf4;border-radius:12px;overflow:hidden}
        .historial-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:16px 20px;border-bottom:1px solid #eef3f7}
        .historial-head h2{font-size:16px;font-weight:700;margin:0;color:#263746}
        .historial-head p{margin:2px 0 0;font-size:12.5px;color:#718394}
        .tabla-historial{margin:0;vertical-align:middle;font-size:13px}
        .tabla-historial thead th{background:#f8fafc;color:#526675;font-weight:600;font-size:12px;white-space:nowrap;padding:11px 16px;border-bottom:1px solid #eef3f7}
        .tabla-historial td{padding:12px 16px;border-color:#eef3f7;color:#375467}
        .tabla-historial .detalle{max-width:520px}
        .tabla-historial .fecha{white-space:nowrap;color:#718394}
        .tono-cumplida{background:#e4f5eb;color:#187545}
        .tono-sin{background:#fdecec;color:#b42318}
        .tono-neutro{background:#eef2f6;color:#526675}
        .chip{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:600;white-space:nowrap}
        .historial-vacio{padding:36px 20px;text-align:center;color:#718394;font-size:13px}
        .historial-vacio .bi{display:block;font-size:26px;color:#cbd5e1;margin-bottom:6px}
        .canal-correo{display:flex;align-items:center;gap:10px;font-size:13px}

        @media(max-width:850px){
            .content-das{padding:18px}
            .regla-card{padding:16px}
        }
    </style>
    @include('partials.das-estilos')
</head>
<body>

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div class="d-flex align-items-start gap-3">
                <div class="page-icono"><i class="bi bi-bell-fill"></i></div>
                <div>
                    <h1 class="page-title">Alertas</h1>
                    <p class="page-subtitle">
                        Reglas automáticas que generan avisos al administrador cuando el cumplimiento se desvía.
                    </p>
                </div>
            </div>

            <form action="{{ route('alertas.evaluar') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-das">
                    <i class="bi bi-play-fill me-1"></i>Evaluar ahora
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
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
            $totalReglas = $reglas->count();
            $reglasActivas = $reglas->where('activa', true)->count();
            $reglasInactivas = $totalReglas - $reglasActivas;

            $iconos = [
                'por_vencer' => 'bi-clock-history',
                'vencida' => 'bi-exclamation-triangle',
                'brecha_mensual' => 'bi-graph-down-arrow',
                'establecimiento_bajo' => 'bi-building-exclamation',
                'sin_ejecucion' => 'bi-person-dash',
            ];
            $tonos = [
                'por_vencer' => 'tono-azul',
                'vencida' => 'tono-rojo',
                'brecha_mensual' => 'tono-ambar',
                'establecimiento_bajo' => 'tono-ambar',
                'sin_ejecucion' => 'tono-gris',
            ];
        @endphp

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="resumen-card">
                    <div class="resumen-icono resumen-azul"><i class="bi bi-list-check"></i></div>
                    <div>
                        <div class="resumen-valor">{{ $totalReglas }}</div>
                        <div class="resumen-label">Reglas configuradas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="resumen-card">
                    <div class="resumen-icono resumen-verde"><i class="bi bi-toggle-on"></i></div>
                    <div>
                        <div class="resumen-valor">{{ $reglasActivas }}</div>
                        <div class="resumen-label">Activas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="resumen-card">
                    <div class="resumen-icono resumen-gris"><i class="bi bi-toggle-off"></i></div>
                    <div>
                        <div class="resumen-valor">{{ $reglasInactivas }}</div>
                        <div class="resumen-label">Inactivas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="resumen-card">
                    <div class="resumen-icono resumen-azul"><i class="bi bi-bell-history"></i></div>
                    <div>
                        <div class="resumen-valor">{{ $totalAlertas }}</div>
                        <div class="resumen-label">Alertas generadas</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="aviso-info mb-4">
            <i class="bi bi-info-circle"></i>
            <span>Las reglas de brecha evalúan el mes anterior o el mes en curso desde el día 20.</span>
        </div>

        <div class="aviso-info mb-4 canal-correo">
            <i class="bi {{ $correoActivo ? 'bi-envelope-check' : 'bi-envelope-slash' }}"></i>
            <span>
                @if($correoActivo)
                    Correo activo: cada alerta nueva se envía a {{ count($destinatarios) }} destinatario(s)
                    @if(count($destinatarios) > 0)
                        ({{ implode(', ', $destinatarios) }})
                    @endif
                    .
                @else
                    El envío por correo está desactivado; las alertas solo quedan como notificación en el sistema.
                @endif

                @if($ultimaEvaluacion)
                    <span class="text-secondary">
                        Última evaluación: {{ \Illuminate\Support\Carbon::parse($ultimaEvaluacion)->format('d/m/Y H:i') }}
                        ({{ $ultimaEvaluacionOrigen === 'manual' ? 'manual' : 'programada' }}).
                    </span>
                @endif
            </span>
        </div>

        @foreach($reglas as $regla)
            <section class="regla-card {{ $regla->activa ? 'activa' : 'inactiva' }}">
                <form method="POST" action="{{ route('alertas.update', $regla) }}">
                    @csrf
                    @method('PUT')

                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="regla-icono {{ $tonos[$regla->tipo] ?? 'tono-azul' }}">
                                <i class="bi {{ $iconos[$regla->tipo] ?? 'bi-bell' }}"></i>
                            </div>
                            <div>
                                <h2 class="regla-titulo">
                                    {{ $regla->nombre }}
                                    <span class="badge {{ $regla->activa ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $regla->activa ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </h2>
                                <p class="regla-desc">{{ $regla->descripcion }}</p>
                            </div>
                        </div>

                        <div class="form-check form-switch regla-switch">
                            <input type="hidden" name="activa" value="0">
                            <input class="form-check-input"
                                   type="checkbox"
                                   role="switch"
                                   id="activa-{{ $regla->id }}"
                                   name="activa"
                                   value="1"
                                   @checked(old('activa', $regla->activa))>
                            <label class="form-check-label" for="activa-{{ $regla->id }}">Activa</label>
                        </div>
                    </div>

                    <div class="regla-parametros">
                        @if($regla->tipo === 'por_vencer')
                            <div class="parametro-campo">
                                <label class="form-label" for="dias-{{ $regla->id }}">Días de aviso antes del plazo</label>
                                <input type="number"
                                       class="form-control"
                                       id="dias-{{ $regla->id }}"
                                       name="dias"
                                       min="1"
                                       max="30"
                                       value="{{ old('dias', $regla->parametro('dias', 3)) }}"
                                       required>
                            </div>
                        @elseif($regla->tipo === 'brecha_mensual' || $regla->tipo === 'establecimiento_bajo')
                            <div class="parametro-campo">
                                <label class="form-label" for="umbral-{{ $regla->id }}">Umbral (%)</label>
                                <input type="number"
                                       class="form-control"
                                       id="umbral-{{ $regla->id }}"
                                       name="umbral"
                                       min="1"
                                       max="100"
                                       step="0.1"
                                       value="{{ old('umbral', $regla->parametro('umbral', 20)) }}"
                                       required>
                            </div>
                        @elseif($regla->tipo === 'sin_ejecucion')
                            <div class="parametro-campo">
                                <label class="form-label" for="meses-{{ $regla->id }}">Meses cerrados consecutivos</label>
                                <input type="number"
                                       class="form-control"
                                       id="meses-{{ $regla->id }}"
                                       name="meses"
                                       min="1"
                                       max="12"
                                       value="{{ old('meses', $regla->parametro('meses', 2)) }}"
                                       required>
                            </div>
                        @else
                            <p class="parametro-vacio">
                                <i class="bi bi-info-circle me-1"></i>Esta regla no tiene parámetros configurables.
                            </p>
                        @endif

                        <button type="submit" class="btn btn-guardar">
                            <i class="bi bi-save me-1"></i>Guardar
                        </button>
                    </div>
                </form>
            </section>
        @endforeach

        <p class="nota-ayuda mb-4">
            <i class="bi bi-info-circle me-1"></i>
            Cada aviso se genera una sola vez por período. Los cambios quedan registrados en la bitácora.
        </p>

        <section class="historial-panel">
            <div class="historial-head">
                <div>
                    <h2><i class="bi bi-clock-history me-1"></i>Historial de alertas generadas</h2>
                    <p>Qué alertas se dispararon, cuándo y si salió el correo.</p>
                </div>
                <span class="badge bg-light text-secondary">
                    {{ $historial->count() }} de {{ $totalAlertas }}
                </span>
            </div>

            @if($historial->isEmpty())
                <div class="historial-vacio">
                    <i class="bi bi-inbox"></i>
                    Todavía no se ha generado ninguna alerta.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table tabla-historial">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Regla</th>
                                <th>Detalle</th>
                                <th>Período</th>
                                <th>Correo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historial as $alerta)
                                @php($estado = $alerta->estadoCorreo())
                                <tr>
                                    <td class="fecha">{{ $alerta->created_at->copy()->timezone('America/Santiago')->format('d/m/Y H:i') }}</td>
                                    <td>{{ $alerta->regla?->nombre ?? $alerta->titulo }}</td>
                                    <td class="detalle">{{ $alerta->mensaje }}</td>
                                    <td>{{ $alerta->periodoLegible() ?? '—' }}</td>
                                    <td>
                                        <span class="chip {{ $estado['clase'] }}" title="{{ $alerta->correo_detalle }}">
                                            {{ $estado['etiqueta'] }}
                                        </span>
                                        @if($alerta->destinatarios > 0)
                                            <span class="text-secondary ms-1">({{ $alerta->destinatarios }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
