<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitácora del Sistema - DAS</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        .content-das{padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:25px}

        /* Tarjetas de resumen */
        .resumen-card{background:#fff;border:1px solid #e3edf4;border-radius:12px;padding:18px;display:flex;align-items:center;gap:14px;height:100%}
        .resumen-icono{width:46px;height:46px;border-radius:12px;background:#e6f5fc;color:#087eb5;display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0}
        .resumen-valor{font-size:24px;font-weight:700;line-height:1.1;color:#263746}
        .resumen-label{color:#718394;font-size:13px}

        /* Filtros */
        .panel-das{background:#fff;border:1px solid #e3edf4;border-radius:12px}
        .filtros{padding:18px;margin-bottom:22px}
        .filtros label{font-size:12px;font-weight:600;color:#526675;margin-bottom:5px}
        .form-control,.form-select{border-radius:7px;min-height:40px;border-color:#dbe6ee}
        .form-control:focus,.form-select:focus{border-color:#168ac4;box-shadow:0 0 0 .2rem rgba(22,138,196,.15)}
        .btn-das{background:#168ac4;color:#fff;border:none}
        .btn-das:hover{background:#0875a9;color:#fff}
        .btn-light-das{background:#e8f5fc;color:#087eb5;border:none}
        .btn-light-das:hover{background:#d5edf9;color:#075f88}

        /* Línea de tiempo */
        .dia-titulo{font-size:13px;font-weight:700;color:#526675;text-transform:uppercase;letter-spacing:.4px;padding:16px 20px 8px}
        .dia-titulo .dia-contador{font-weight:600;color:#9aabb8;text-transform:none;letter-spacing:0}
        .registro{display:flex;gap:14px;padding:14px 20px;border-top:1px solid #eef3f7}
        .registro:hover{background:#fafcfe}
        .registro-icono{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
        .registro-cuerpo{flex:1;min-width:0}
        .registro-descripcion{font-weight:600;color:#263746;overflow-wrap:anywhere}
        .registro-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px 14px;margin-top:4px;color:#718394;font-size:13px}
        .registro-meta i{margin-right:3px}
        .registro-hora{color:#526675;font-size:13px;font-weight:600;white-space:nowrap}
        .chip{display:inline-block;padding:3px 9px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}
        .chip-modulo{background:#eaf5fb;color:#375467}
        .avatar-mini{width:22px;height:22px;border-radius:50%;object-fit:cover;vertical-align:middle}
        .btn-detalle{background:none;border:none;padding:0;color:#087eb5;font-size:13px;font-weight:600}
        .btn-detalle:hover{color:#075f88;text-decoration:underline}
        .btn-detalle .bi-chevron-down{transition:transform .2s}
        .btn-detalle[aria-expanded="true"] .bi-chevron-down{transform:rotate(180deg)}

        /* Detalle de cambios */
        .cambios{margin-top:10px;border:1px solid #e3edf4;border-radius:9px;overflow:hidden}
        .cambios table{margin:0;font-size:13px}
        .cambios th{background:#f4f8fc;color:#526675;font-weight:600;padding:8px 12px}
        .cambios td{padding:8px 12px;vertical-align:middle;overflow-wrap:anywhere}
        .valor-antes{color:#b42318;background:#fdecec;border-radius:5px;padding:1px 6px;text-decoration:line-through;text-decoration-color:rgba(180,35,24,.4)}
        .valor-despues{color:#187545;background:#e4f5eb;border-radius:5px;padding:1px 6px}
        .valor-vacio{color:#9aabb8;font-style:italic}

        /* Colores por tipo de acción (mismos tonos suaves que el resto del sistema) */
        .tono-crear{background:#e4f5eb;color:#187545}
        .tono-editar{background:#e6f5fc;color:#087eb5}
        .tono-eliminar{background:#fdecec;color:#b42318}
        .tono-estado{background:#fff4dc;color:#946200}
        .tono-sesion{background:#eef2f6;color:#526675}
        .tono-exportar{background:#ecf0fb;color:#3d55a8}

        .estado-vacio{text-align:center;padding:50px 20px;color:#718394}
        .estado-vacio .bi{font-size:42px;color:#b9d9ea;display:block;margin-bottom:10px}

        .pagination{margin:0}
        .page-link{color:#087eb5}
        .page-item.active .page-link{background:#168ac4;border-color:#168ac4}

        @media(max-width:850px){
            .content-das{padding:18px}
            .registro{padding:12px 14px}
            .registro-hora{display:none}
        }
    </style>
    @include('partials.das-estilos')
</head>
<body>
@php
    // Ícono y color según el tipo de acción.
    $estiloAccion = function (string $accion): array {
        return match ($accion) {
            'Creación' => ['bi-plus-lg', 'tono-crear'],
            'Actualización' => ['bi-pencil', 'tono-editar'],
            'Eliminación' => ['bi-trash3', 'tono-eliminar'],
            'Cambio de estado' => ['bi-toggle-on', 'tono-estado'],
            'Inicio de sesión' => ['bi-box-arrow-in-right', 'tono-sesion'],
            'Cierre de sesión' => ['bi-box-arrow-right', 'tono-sesion'],
            'Intento fallido' => ['bi-shield-exclamation', 'tono-eliminar'],
            'Exportación' => ['bi-download', 'tono-exportar'],
            default => ['bi-activity', 'tono-editar'],
        };
    };

    // Las fechas se guardan en UTC; se muestran en hora de Chile.
    $zona = \App\Http\Controllers\BitacoraController::ZONA;
    $horaLocal = fn ($fecha) => $fecha->copy()->timezone($zona);

    // Agrupar los registros de esta página por día.
    $registrosPorDia = $registros->getCollection()->groupBy(fn ($r) => $horaLocal($r->created_at)->toDateString());

    $tituloDia = function (string $fecha): string {
        $dia = \Illuminate\Support\Carbon::parse($fecha, \App\Http\Controllers\BitacoraController::ZONA);
        if ($dia->isToday()) return 'Hoy';
        if ($dia->isYesterday()) return 'Ayer';
        return ucfirst($dia->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY'));
    };
@endphp

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <h1 class="page-title">Bitácora del sistema</h1>
        <p class="page-subtitle">
            @if($esAdmin)
                Registro de todo lo que se hace en el sistema: quién lo hizo, qué cambió y cuándo.
            @else
                Registro de tu actividad en el sistema.
            @endif
        </p>

        {{-- Resumen --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <div class="resumen-valor">{{ number_format($resumen['total'], 0, ',', '.') }}</div>
                        <div class="resumen-label">Registros totales</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-calendar-check"></i></div>
                    <div>
                        <div class="resumen-valor">{{ number_format($resumen['hoy'], 0, ',', '.') }}</div>
                        <div class="resumen-label">Acciones hoy</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <div class="resumen-valor">{{ number_format($resumen['semana'], 0, ',', '.') }}</div>
                        <div class="resumen-label">Últimos 7 días</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <div class="resumen-icono"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="resumen-valor">{{ number_format($resumen['usuarios_hoy'], 0, ',', '.') }}</div>
                        <div class="resumen-label">Usuarios activos hoy</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filtros --}}
        <form method="GET" action="{{ route('bitacora') }}" class="panel-das filtros">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" name="buscar" class="form-control"
                           value="{{ request('buscar') }}" placeholder="Ej. nombre de usuario, consulta…" maxlength="100">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="modulo">Módulo</label>
                    <select id="modulo" name="modulo" class="form-select">
                        <option value="">Todos</option>
                        @foreach($modulos as $modulo)
                            <option value="{{ $modulo }}" @selected(request('modulo') === $modulo)>{{ $modulo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="accion">Acción</label>
                    <select id="accion" name="accion" class="form-select">
                        <option value="">Todas</option>
                        @foreach($acciones as $accion)
                            <option value="{{ $accion }}" @selected(request('accion') === $accion)>{{ $accion }}</option>
                        @endforeach
                    </select>
                </div>
                @if($esAdmin)
                    <div class="col-12 col-lg-4">
                        <label for="usuario_id">Usuario</label>
                        <select id="usuario_id" name="usuario_id" class="form-select">
                            <option value="">Todos los usuarios</option>
                            @foreach($usuarios as $u)
                                <option value="{{ $u->id }}" @selected((string) request('usuario_id') === (string) $u->id)>
                                    {{ $u->nombre }} {{ $u->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-4">
                        <label for="establecimiento_id">Establecimiento</label>
                        <select id="establecimiento_id" name="establecimiento_id" class="form-select">
                            <option value="">Todos los establecimientos</option>
                            @foreach($establecimientos ?? [] as $est)
                                <option value="{{ $est->id }}" @selected((string) request('establecimiento_id') === (string) $est->id)>
                                    {{ $est->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-6 col-lg-2">
                    <label for="desde">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control" value="{{ request('desde') }}">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="hasta">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control" value="{{ request('hasta') }}">
                </div>
                <div class="col-12 col-lg d-flex gap-2 justify-content-lg-end">
                    @if($hayFiltros)
                        <a href="{{ route('bitacora') }}" class="btn btn-light-das">
                            <i class="bi bi-x-lg me-1"></i>Limpiar
                        </a>
                    @endif
                    <button type="submit" class="btn btn-das px-4">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                </div>
            </div>
        </form>

        {{-- Registros --}}
        <section class="panel-das">
            <div class="d-flex justify-content-between align-items-center px-4 pt-3 pb-1">
                <h2 class="fs-5 fw-bold mb-0">Actividad</h2>
                <span class="text-secondary small">
                    @if($registros->total() > 0)
                        Mostrando {{ $registros->firstItem() }}–{{ $registros->lastItem() }} de {{ $registros->total() }}
                    @endif
                </span>
            </div>

            @forelse($registrosPorDia as $fecha => $registrosDelDia)
                <div class="dia-titulo">
                    {{ $tituloDia($fecha) }}
                    <span class="dia-contador">· {{ $registrosDelDia->count() }} {{ $registrosDelDia->count() === 1 ? 'acción' : 'acciones' }}</span>
                </div>

                @foreach($registrosDelDia as $registro)
                    @php
                        [$icono, $tono] = $estiloAccion($registro->accion);
                        $cambios = $registro->cambios ?? [];
                        $tieneAntes = collect($cambios)->contains(fn ($c) => filled($c['antes'] ?? null));
                        $tieneDespues = collect($cambios)->contains(fn ($c) => filled($c['despues'] ?? null));
                    @endphp

                    <div class="registro">
                        <div class="registro-icono {{ $tono }}" title="{{ $registro->accion }}">
                            <i class="bi {{ $icono }}"></i>
                        </div>

                        <div class="registro-cuerpo">
                            <div class="registro-descripcion">{{ $registro->descripcion }}</div>

                            <div class="registro-meta">
                                <span>
                                    @if($registro->usuario?->foto_perfil)
                                        <img src="{{ asset('storage/' . $registro->usuario->foto_perfil) }}" class="avatar-mini me-1" alt="">
                                    @else
                                        <i class="bi bi-person-circle"></i>
                                    @endif
                                    {{ $registro->usuario ? trim($registro->usuario->nombre . ' ' . $registro->usuario->apellido) : 'Usuario desconocido' }}
                                </span>
                                <span class="chip {{ $tono }}">{{ $registro->accion }}</span>
                                <span class="chip chip-modulo">{{ $registro->modulo }}</span>
                                @if($esAdmin && $registro->ip)
                                    <span title="Dirección IP"><i class="bi bi-hdd-network"></i>{{ $registro->ip }}</span>
                                @endif
                                @if(!empty($cambios))
                                    <button type="button" class="btn-detalle" data-bs-toggle="collapse"
                                            data-bs-target="#detalle{{ $registro->id }}" aria-expanded="false"
                                            aria-controls="detalle{{ $registro->id }}">
                                        Ver detalle <i class="bi bi-chevron-down"></i>
                                    </button>
                                @endif
                            </div>

                            @if(!empty($cambios))
                                <div class="collapse" id="detalle{{ $registro->id }}">
                                    <div class="cambios table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th style="width:28%">Campo</th>
                                                    @if($tieneAntes)<th>Antes</th>@endif
                                                    @if($tieneDespues)<th>{{ $tieneAntes ? 'Después' : 'Valor' }}</th>@endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($cambios as $cambio)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $cambio['campo'] ?? '—' }}</td>
                                                        @if($tieneAntes)
                                                            <td>
                                                                @if(filled($cambio['antes'] ?? null))
                                                                    <span class="{{ $tieneDespues ? 'valor-antes' : '' }}">{{ $cambio['antes'] }}</span>
                                                                @else
                                                                    <span class="valor-vacio">vacío</span>
                                                                @endif
                                                            </td>
                                                        @endif
                                                        @if($tieneDespues)
                                                            <td>
                                                                @if(filled($cambio['despues'] ?? null))
                                                                    <span class="{{ $tieneAntes ? 'valor-despues' : '' }}">{{ $cambio['despues'] }}</span>
                                                                @else
                                                                    <span class="valor-vacio">vacío</span>
                                                                @endif
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="registro-hora" title="{{ $horaLocal($registro->created_at)->format('d/m/Y H:i:s') }}">
                            {{ $horaLocal($registro->created_at)->format('H:i') }}
                        </div>
                    </div>
                @endforeach
            @empty
                <div class="estado-vacio">
                    <i class="bi bi-inbox"></i>
                    @if($hayFiltros)
                        No hay registros que coincidan con los filtros.
                        <div class="mt-2"><a href="{{ route('bitacora') }}" class="btn btn-light-das btn-sm">Quitar filtros</a></div>
                    @else
                        Todavía no hay actividad registrada. Cada acción que se haga en el sistema aparecerá aquí.
                    @endif
                </div>
            @endforelse

            @if($registros->hasPages())
                <div class="d-flex justify-content-center px-4 py-3 border-top">
                    {{ $registros->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </main>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
