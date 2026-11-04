<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones - DAS</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        .content-das{padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:0}
        .panel-das{background:#fff;border:1px solid #e3e9ef;border-radius:12px;overflow:hidden}
        .pestanas{display:flex;gap:6px;padding:14px 18px;border-bottom:1px solid #eef3f7}
        .pestana{padding:7px 14px;border-radius:999px;font-size:13.5px;font-weight:600;color:#526675;text-decoration:none;background:#f1f5f9}
        .pestana:hover{color:#0f172a}
        .pestana.activa{background:#0f172a;color:#fff}
        .notif-fila{display:flex;gap:14px;align-items:flex-start;padding:16px 18px;border-bottom:1px solid #f1f5f9}
        .notif-fila.no-leida{background:#f0fbf9}
        .notif-fila-icono{width:40px;height:40px;flex-shrink:0;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px}
        .notif-fila-cuerpo{flex:1;min-width:0}
        .notif-fila-titulo{font-weight:700;color:#263746}
        .notif-fila-mensaje{color:#526675;font-size:14px;margin-top:2px}
        .notif-fila-tiempo{color:#94a3b8;font-size:12.5px;margin-top:4px}
        .punto-nueva{display:inline-block;width:8px;height:8px;margin-left:6px;border-radius:50%;background:#00bfa5;vertical-align:middle}
        .btn-ver{border:1px solid #d5dee6;background:#fff;color:#465b6b;font-size:13px;white-space:nowrap}
        .btn-ver:hover{background:#f1f5f9}
        .btn-das-oscuro{background:#0f172a;color:#fff;border:none}
        .btn-das-oscuro:hover{background:#1e293b;color:#fff}
        .estado-vacio{text-align:center;padding:50px 20px;color:#718394}
        .estado-vacio .bi{font-size:42px;color:#cbd5e1;display:block;margin-bottom:10px}
        .nota-ayuda{font-size:13px;color:#718394}
        .pagination{margin:0}
        .page-link{color:#0f172a}
        .page-item.active .page-link{background:#0f172a;border-color:#0f172a}
        @media(max-width:850px){ .content-das{padding:18px} }
    </style>
    @include('partials.das-estilos')
</head>
<body>

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="page-title">Notificaciones</h1>
                @if($esAdmin ?? true)
                    <p class="page-subtitle">Avisos sobre las tareas asignadas: cuando se completan y cuando se acerca o pasa su fecha límite.</p>
                @else
                    <p class="page-subtitle">Avisos sobre tus tareas: cuando se te asigna una nueva y cuando se acerca su fecha límite.</p>
                @endif
            </div>
            @if($totalNoLeidas > 0)
                <form action="{{ route('notificaciones.leer-todas') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-das-oscuro btn-sm px-3">
                        <i class="bi bi-check2-all me-1"></i>Marcar todas como leídas
                    </button>
                </form>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <section class="panel-das">
            <div class="pestanas">
                <a href="{{ route('notificaciones.index') }}" class="pestana {{ $soloNoLeidas ? '' : 'activa' }}">Todas</a>
                <a href="{{ route('notificaciones.index', ['ver' => 'no_leidas']) }}" class="pestana {{ $soloNoLeidas ? 'activa' : '' }}">
                    No leídas ({{ $totalNoLeidas }})
                </a>
            </div>

            @forelse($notificaciones as $notif)
                @php($estilo = $notif->estilo())
                <div class="notif-fila {{ $notif->leida_at ? '' : 'no-leida' }}">
                    <span class="notif-fila-icono {{ $estilo['tono'] }}"><i class="bi {{ $estilo['icono'] }}"></i></span>
                    <div class="notif-fila-cuerpo">
                        <div class="notif-fila-titulo">
                            {{ $notif->titulo }}
                            @unless($notif->leida_at)<span class="punto-nueva" title="Sin leer"></span>@endunless
                        </div>
                        <div class="notif-fila-mensaje">{{ $notif->mensaje }}</div>
                        <div class="notif-fila-tiempo">
                            {{ $notif->created_at->locale('es')->diffForHumans() }}
                            · {{ $notif->created_at->copy()->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <form action="{{ route('notificaciones.leer', $notif) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-ver btn-sm">Ver tarea <i class="bi bi-arrow-right"></i></button>
                    </form>
                </div>
            @empty
                <div class="estado-vacio">
                    <i class="bi bi-bell-slash"></i>
                    @if($soloNoLeidas)
                        No tienes notificaciones sin leer.
                    @else
                        Todavía no hay notificaciones. Aparecerán aquí cuando una tarea se complete o se acerque su fecha límite.
                    @endif
                </div>
            @endforelse

            @if($notificaciones->hasPages())
                <div class="d-flex justify-content-center px-4 py-3">
                    {{ $notificaciones->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>

        <p class="nota-ayuda mt-3 mb-0">
            <i class="bi bi-info-circle me-1"></i>
            @if($esAdmin ?? true)
                Se avisa cuando faltan {{ $diasAviso }} días o menos para la fecha límite de una tarea sin completar.
            @else
                Te avisamos cuando se te asigna una tarea, una semana antes de su fecha límite y cuando faltan {{ $diasAviso }} días o menos.
            @endif
        </p>
    </main>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
