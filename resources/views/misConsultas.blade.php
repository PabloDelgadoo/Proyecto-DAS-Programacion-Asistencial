<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Consultas - DAS</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        .content-das{padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:0}
        .chip-asignado{display:inline-flex;align-items:center;gap:6px;background:#e6f5fc;color:#087eb5;border-radius:999px;padding:6px 14px;font-size:13px;font-weight:600;white-space:nowrap}

        /* Tarjetas de resumen */
        .resumen-card{background:#fff;border:1px solid #e3edf4;border-radius:12px;padding:18px;display:flex;align-items:center;gap:14px;height:100%}
        .resumen-icono{width:46px;height:46px;border-radius:12px;background:#e6f5fc;color:#087eb5;display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0}
        .resumen-valor{font-size:24px;font-weight:700;line-height:1.1;color:#263746}
        .resumen-label{color:#718394;font-size:13px}

        /* Panel, filtros y botones */
        .panel-das{background:#fff;border:1px solid #e3edf4;border-radius:12px}
        .filtros{padding:16px 20px;border-bottom:1px solid #eef3f7}
        .form-control,.form-select{border-radius:7px;min-height:40px;border-color:#dbe6ee}
        .form-control:focus,.form-select:focus{border-color:#168ac4;box-shadow:0 0 0 .2rem rgba(22,138,196,.15)}
        .btn-das{background:#168ac4;color:#fff;border:none}
        .btn-das:hover{background:#0875a9;color:#fff}
        .btn-light-das{background:#e8f5fc;color:#087eb5;border:none}
        .btn-light-das:hover{background:#d5edf9;color:#075f88}

        /* Tabla */
        .table{margin:0;vertical-align:middle}
        .table thead th{background:#eaf5fb;color:#375467;font-weight:600;font-size:13px;white-space:nowrap;padding:12px 16px;border-bottom:none}
        .table td{padding:14px 16px;border-color:#eef3f7}
        .consulta-nombre{font-weight:600;color:#263746}
        .barra{height:7px;border-radius:999px;background:#e8eef3;overflow:hidden;min-width:90px}
        .barra > div{height:100%;border-radius:999px;background:#168ac4}
        .barra.cumplida > div{background:#2a9d61}
        .chip{display:inline-block;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}
        .tono-cumplida{background:#e4f5eb;color:#187545}
        .tono-curso{background:#fff4dc;color:#946200}
        .tono-sin{background:#fdecec;color:#b42318}
        .tono-neutro{background:#eef2f6;color:#526675}

        .tono-vencida{background:#fdecec;color:#b42318}
        .panel-titulo{padding:16px 20px;border-bottom:1px solid #eef3f7;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
        .panel-titulo h2{font-size:16px;font-weight:700;margin:0;color:#263746}

        .estado-vacio{text-align:center;padding:50px 20px;color:#718394}
        .estado-vacio .bi{font-size:42px;color:#b9d9ea;display:block;margin-bottom:10px}

        /* Semáforo de cumplimiento personal */
        .semaforo-panel{display:grid;grid-template-columns:auto 1fr auto;gap:28px;align-items:center;padding:22px 24px}
        .semaforo{background:#1f2a37;border-radius:22px;padding:12px 10px;display:flex;flex-direction:column;gap:10px;box-shadow:inset 0 0 0 3px #111827}
        .semaforo .luz{width:46px;height:46px;border-radius:50%;opacity:.18;transition:opacity .2s}
        .semaforo .luz.rojo{background:#ef4444}.semaforo .luz.amarillo{background:#f59e0b}.semaforo .luz.verde{background:#22c55e}
        .semaforo .luz.encendida{opacity:1;box-shadow:0 0 18px 4px currentColor}
        .semaforo .luz.rojo.encendida{color:rgba(239,68,68,.55)}.semaforo .luz.amarillo.encendida{color:rgba(245,158,11,.55)}.semaforo .luz.verde.encendida{color:rgba(34,197,94,.55)}
        .semaforo-pct{font-size:44px;font-weight:800;line-height:1;color:#263746}
        .semaforo-estado{display:inline-block;font-size:12px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;padding:4px 10px;border-radius:999px;margin-bottom:8px}
        .semaforo-estado.verde{background:#e4f5eb;color:#187545}.semaforo-estado.amarillo{background:#fff4dc;color:#946200}
        .semaforo-estado.rojo{background:#fdecec;color:#b42318}.semaforo-estado.sin{background:#eef2f6;color:#526675}
        .semaforo-msg{color:#526675;font-size:14px;margin:6px 0 10px}
        .semaforo-datos{display:flex;flex-wrap:wrap;gap:6px 18px;font-size:13px;color:#526675}
        .semaforo-datos strong{color:#263746}
        .semaforo-conteo{display:flex;flex-direction:column;gap:8px;min-width:170px}
        .semaforo-conteo .fila{display:flex;align-items:center;gap:8px;font-size:13px;color:#526675}
        .punto{width:12px;height:12px;border-radius:50%;display:inline-block;flex-shrink:0}
        .punto.verde{background:#22c55e}.punto.amarillo{background:#f59e0b}.punto.rojo{background:#ef4444}
        .semaforo-leyenda{font-size:11.5px;color:#8a9aab;margin-top:4px}
        html.dark .semaforo-pct,html.dark .semaforo-datos strong{color:#e2e8f0}
        html.dark .semaforo-msg,html.dark .semaforo-datos,html.dark .semaforo-conteo .fila{color:#94a3b8}
        @media(max-width:850px){ .semaforo-panel{grid-template-columns:auto 1fr} .semaforo-conteo{grid-column:1 / -1;flex-direction:row;flex-wrap:wrap} }

        @media(max-width:850px){ .content-das{padding:18px} }
    </style>
    @include('partials.das-estilos')
</head>
<body>
@php
    $nombreUsuario = trim(($usuarioActual->nombre ?? '') . ' ' . ($usuarioActual->apellido ?? '')) ?: ($usuarioActual->usuario ?? 'Usuario');

    // Estado de cada consulta según su avance del mes.
    $estadoConsulta = function ($consulta): array {
        $meta = (int) $consulta->meta_mensual;
        $hechas = (int) $consulta->realizadas;

        if ($meta <= 0) return ['Sin meta', 'tono-neutro'];
        if ($hechas >= $meta) return ['Cumplida', 'tono-cumplida'];
        if ($hechas > 0) return ['En curso', 'tono-curso'];
        return ['Sin avance', 'tono-sin'];
    };
@endphp

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="page-title">Mis consultas</h1>
                <p class="page-subtitle">Consultas asignadas a <strong>{{ $nombreUsuario }}</strong> y su avance del mes.</p>
            </div>
            <span class="chip-asignado"><i class="bi bi-person-check"></i>Asignadas a mí</span>
        </div>

        {{-- Resumen --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-clipboard-check"></i></div>
                    <div>
                        <div class="resumen-valor">{{ $metricas['asignadas'] }}</div>
                        <div class="resumen-label">Consultas asignadas</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-bullseye"></i></div>
                    <div>
                        <div class="resumen-valor">{{ number_format($metricas['meta'], 0, ',', '.') }}</div>
                        <div class="resumen-label">Meta mensual total</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="resumen-valor">{{ number_format($metricas['realizadas'], 0, ',', '.') }}</div>
                        <div class="resumen-label">Realizadas</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <div class="resumen-valor">{{ $metricas['cumplimiento'] }}%</div>
                        <div class="resumen-label">Cumplimiento · {{ $metricas['cumplidas'] }} de {{ $metricas['asignadas'] }} cumplidas</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Semáforo de cumplimiento personal (tareas del mes actual) --}}
        @php
            $s = $semaforo ?? null;
            $colorTarea = function ($pct) use ($s) {
                if (!$s) return 'rojo';
                return $pct >= $s['umbrales']['verde'] ? 'verde' : ($pct >= $s['umbrales']['amarillo'] ? 'amarillo' : 'rojo');
            };
        @endphp
        @if($s)
            <section class="panel-das mb-4" id="mi-semaforo">
                <div class="panel-titulo">
                    <div>
                        <h2><i class="bi bi-stoplights me-2"></i>Mi semáforo de cumplimiento</h2>
                        <small class="text-secondary">Horas ejecutadas de tus tareas de {{ $s['periodo'] }}.</small>
                    </div>
                </div>
                <div class="semaforo-panel">
                    <div class="semaforo" role="img" aria-label="Semáforo en {{ $s['estado'] === 'sin' ? 'gris' : $s['estado'] }}">
                        <span class="luz rojo {{ $s['estado'] === 'rojo' ? 'encendida' : '' }}"></span>
                        <span class="luz amarillo {{ $s['estado'] === 'amarillo' ? 'encendida' : '' }}"></span>
                        <span class="luz verde {{ $s['estado'] === 'verde' ? 'encendida' : '' }}"></span>
                    </div>

                    <div>
                        <span class="semaforo-estado {{ $s['estado'] }}">
                            {{ ['verde' => 'En verde', 'amarillo' => 'En amarillo', 'rojo' => 'En rojo', 'sin' => 'Sin tareas'][$s['estado']] }}
                        </span>
                        <div class="semaforo-pct">{{ $s['porcentaje'] }}%</div>
                        <p class="semaforo-msg">{{ $s['mensaje'] }}</p>
                        @if($s['tareas'] > 0)
                            <div class="semaforo-datos">
                                <span>Horas: <strong>{{ number_format($s['ejecutadas'], 1, ',', '.') }} de {{ number_format($s['programadas'], 1, ',', '.') }} h</strong></span>
                                <span>A esta altura del mes deberías llevar cerca del <strong>{{ $s['esperado'] }}%</strong></span>
                            </div>
                        @endif
                        <div class="semaforo-leyenda">
                            Verde: {{ $s['umbrales']['verde'] }}% o más · Amarillo: {{ $s['umbrales']['amarillo'] }}% a {{ $s['umbrales']['verde'] - 1 }}% · Rojo: menos de {{ $s['umbrales']['amarillo'] }}%
                        </div>
                    </div>

                    @if($s['tareas'] > 0)
                        <div class="semaforo-conteo">
                            <div class="small fw-semibold text-secondary">Mis tareas del mes</div>
                            <div class="fila"><span class="punto verde"></span>{{ $s['conteo']['verde'] }} en verde</div>
                            <div class="fila"><span class="punto amarillo"></span>{{ $s['conteo']['amarillo'] }} en amarillo</div>
                            <div class="fila"><span class="punto rojo"></span>{{ $s['conteo']['rojo'] }} en rojo</div>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- Tareas asignadas (asignaciones de horas) --}}
        @php
            $nombresMeses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
                7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
            $hoy = now('America/Santiago')->startOfDay();
        @endphp
        <section class="panel-das mb-4">
            <div class="panel-titulo">
                <div>
                    <h2><i class="bi bi-clock-history me-2"></i>Mis tareas asignadas</h2>
                    <small class="text-secondary">Registra aquí las horas que trabajas en cada tarea.</small>
                </div>
                <a href="{{ route('asignacion-horas.index') }}" class="btn btn-light-das btn-sm">Ver todas</a>
            </div>

            @if(($tareas ?? collect())->isEmpty())
                <div class="estado-vacio py-4">
                    Aún no tienes tareas asignadas. Cuando el administrador te asigne una, aparecerá aquí.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:46px" title="Semáforo">
                                    <i class="bi bi-stoplights"></i>
                                </th>
                                <th>Tarea</th>
                                <th>Periodo</th>
                                <th class="text-center">Horas</th>
                                <th style="min-width:170px">Avance</th>
                                <th>Fecha límite</th>
                                <th>Estado</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tareas as $tarea)
                                @php
                                    $programadas = (float) $tarea->horas_programadas;
                                    $ejecutadas = (float) $tarea->horas_ejecutadas;
                                    $avance = $programadas > 0 ? min(100, round($ejecutadas / $programadas * 100)) : 0;
                                    $completa = $programadas > 0 && $ejecutadas >= $programadas;
                                    $limite = $tarea->fecha_limite ? $tarea->fecha_limite->copy()->startOfDay() : null;

                                    // Estado de la tarea según sus horas y su fecha límite
                                    if ($completa) {
                                        [$estadoTexto, $estadoTono] = ['Completada', 'tono-cumplida'];
                                    } elseif ($limite && $limite->lt($hoy)) {
                                        [$estadoTexto, $estadoTono] = ['Vencida', 'tono-vencida'];
                                    } elseif ($limite && $hoy->diffInDays($limite) <= 3) {
                                        [$estadoTexto, $estadoTono] = ['Por vencer', 'tono-curso'];
                                    } else {
                                        [$estadoTexto, $estadoTono] = ['En curso', 'tono-neutro'];
                                    }
                                @endphp
                                <tr>
                                    <td class="text-center">
                                        <span class="punto {{ $colorTarea($avance) }}" title="{{ $avance }}% de avance"></span>
                                    </td>
                                    <td class="consulta-nombre">{{ $tarea->actividad?->nombre ?? 'Sin actividad' }}</td>
                                    <td>{{ $nombresMeses[$tarea->mes] ?? $tarea->mes }} {{ $tarea->anio }}</td>
                                    <td class="text-center">{{ number_format($ejecutadas, 1, ',', '.') }} de {{ number_format($programadas, 1, ',', '.') }} h</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="barra flex-grow-1 {{ $completa ? 'cumplida' : '' }}">
                                                <div style="width: {{ $avance }}%"></div>
                                            </div>
                                            <span class="small fw-semibold text-secondary" style="min-width:38px">{{ $avance }}%</span>
                                        </div>
                                    </td>
                                    <td>{{ $tarea->fecha_limite ? $tarea->fecha_limite->format('d/m/Y') : 'Sin fecha' }}</td>
                                    <td><span class="chip {{ $estadoTono }}">{{ $estadoTexto }}</span></td>
                                    <td class="text-center">
                                        @if(!$completa)
                                            <a href="{{ route('asignacion-horas.index', ['registrar' => $tarea->id]) }}" class="btn btn-das btn-sm text-nowrap">
                                                <i class="bi bi-plus-circle me-1"></i>Registrar horas
                                            </a>
                                        @else
                                            <span class="text-secondary small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Listado --}}
        <section class="panel-das">
            <form method="GET" action="{{ route('mis-consultas') }}" class="filtros row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}"
                               placeholder="Buscar en mis consultas…" maxlength="100">
                    </div>
                </div>
                <div class="col-7 col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="cumplida" @selected(request('estado') === 'cumplida')>Cumplida</option>
                        <option value="en_curso" @selected(request('estado') === 'en_curso')>En curso</option>
                        <option value="sin_avance" @selected(request('estado') === 'sin_avance')>Sin avance</option>
                    </select>
                </div>
                <div class="col-5 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-das flex-grow-1"><i class="bi bi-funnel me-1"></i>Filtrar</button>
                    @if($hayFiltros)
                        <a href="{{ route('mis-consultas') }}" class="btn btn-light-das" title="Quitar filtros"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>

            @if($consultas->isEmpty())
                <div class="estado-vacio">
                    <i class="bi bi-inbox"></i>
                    @if($hayFiltros)
                        No hay consultas que coincidan con los filtros.
                    @else
                        Aún no tienes consultas asignadas. Cuando el administrador te asigne una, aparecerá aquí.
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Consulta</th>
                                <th class="text-center">Meta mensual</th>
                                <th class="text-center">Realizadas</th>
                                <th class="text-center">Pendientes</th>
                                <th style="min-width:170px">Avance</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                       <tbody>
    @forelse($consultas as $consulta)
        @php
            $meta = (int) ($consulta->meta_mensual ?? 0);
            $hechas = (int) ($consulta->realizadas ?? 0);
            $avance = $meta > 0 ? min(100, (int) round($hechas / $meta * 100)) : 0;
            [$estadoTexto, $estadoClase] = $estadoConsulta($consulta);
        @endphp

        <tr>
            <td>{{ $consulta->nombre ?? 'Sin nombre' }}</td>
            <td class="text-center">{{ $meta }}</td>
            <td class="text-center">{{ $hechas }}</td>
            <td class="text-center">{{ max(0, $meta - $hechas) }}</td>
            <td style="min-width:170px">
                <div class="d-flex align-items-center gap-2">
                    <div class="barra flex-grow-1 {{ $meta > 0 && $hechas >= $meta ? 'cumplida' : '' }}">
                        <div style="width: {{ $avance }}%;"></div>
                    </div>
                    <span class="small text-muted">{{ $avance }}%</span>
                </div>
            </td>
            <td>
                <span class="chip {{ $estadoClase }}">{{ $estadoTexto }}</span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center py-4">
                Todavía no tienes consultas asignadas.
            </td>
        </tr>
    @endforelse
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
