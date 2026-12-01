{{-- Menú lateral compartido: misma estructura, medidas y colores que partials.app-sidebar (layout Tailwind) --}}
@php($esAdminMenu = Auth::user()?->rol === 'Administrador')
<aside class="ds-sidebar">
    <a href="{{ route('dashboard') }}" class="ds-sidebar-marca">
        <span class="ds-marca-icono">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </span>
        <span class="ds-marca-texto">
            <span class="ds-marca-titulo">DAS</span>
            <span class="ds-marca-subtitulo">Programación</span>
        </span>
    </a>

    <nav class="ds-sidebar-nav">
        <div>
            <p class="ds-sidebar-seccion"><span>01</span> Operación</p>

            <div class="ds-sidebar-grupo">
                @if($esAdminMenu)
                    <a href="{{ route('dashboard') }}" class="ds-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>Dashboard
                    </a>
                    <a href="{{ route('asignacion-horas.index') }}" class="ds-link {{ request()->is('asignacion-horas*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>Asignación de Tareas
                    </a>
                    <a href="{{ route('agendas.index') }}" class="ds-link {{ request()->is('agendas*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week"></i>Agendas
                    </a>
                @endif

                @if(Auth::user()?->rol === 'Usuario')
                    <a href="{{ route('mis-consultas') }}" class="ds-link {{ request()->is('mis-consultas*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check"></i>Mis consultas
                    </a>
                    {{-- El usuario solo ve sus propias tareas y su propia actividad --}}
                    <a href="{{ route('asignacion-horas.index') }}" class="ds-link {{ request()->is('asignacion-horas*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>Asignación de Tareas
                    </a>
                    <a href="{{ route('mi-cumplimiento') }}" class="ds-link {{ request()->is('mi-cumplimiento*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i>Mi cumplimiento
                    </a>
                    <a href="{{ route('mi-agenda') }}" class="ds-link {{ request()->is('mi-agenda*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week"></i>Mi agenda
                    </a>
                    <a href="{{ route('registro-diario.index') }}" class="ds-link {{ request()->is('registro-diario*') ? 'active' : '' }}">
                        <i class="bi bi-pencil-square"></i>Registro diario
                    </a>
                    <a href="{{ route('notificaciones.index') }}" class="ds-link {{ request()->is('notificaciones*') ? 'active' : '' }}">
                        <i class="bi bi-bell"></i>Notificaciones
                        @if(($notifNoLeidas ?? 0) > 0)
                            <span class="ds-link-contador">{{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}</span>
                        @endif
                    </a>
                    <a href="{{ route('bitacora') }}" class="ds-link {{ request()->is('bitacora*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i>Bitácora
                    </a>
                @endif
            </div>
        </div>

        @if($esAdminMenu)
            <div>
                <p class="ds-sidebar-seccion"><span>02</span> Administración</p>

                <div class="ds-sidebar-grupo">
                    <a href="{{ route('usuarios') }}" class="ds-link {{ request()->is('usuarios*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>Usuarios
                    </a>
                    <a href="{{ route('establecimientos') }}" class="ds-link {{ request()->is('establecimientos*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>Establecimientos
                    </a>
                    <a href="{{ route('actividades') }}" class="ds-link {{ request()->is('actividades*') ? 'active' : '' }}">
                        <i class="bi bi-list-check"></i>Actividades
                    </a>
                    <a href="{{ route('roles') }}" class="ds-link {{ request()->is('roles*') ? 'active' : '' }}">
                        <i class="bi bi-shield-lock"></i>Roles
                    </a>
                    <a href="{{ route('configuracion.index') }}" class="ds-link {{ request()->is('configuracion*') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i>Configuración
                    </a>
                    <a href="{{ route('alertas.index') }}" class="ds-link {{ request()->is('alertas*') ? 'active' : '' }}">
                        <i class="bi bi-bell-fill"></i>Alertas
                    </a>
                </div>
            </div>

            <div>
                <p class="ds-sidebar-seccion"><span>03</span> Control</p>

                <div class="ds-sidebar-grupo">
                    <a href="{{ route('notificaciones.index') }}" class="ds-link {{ request()->is('notificaciones*') ? 'active' : '' }}">
                        <i class="bi bi-bell"></i>Notificaciones
                        @if(($notifNoLeidas ?? 0) > 0)
                            <span class="ds-link-contador">{{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}</span>
                        @endif
                    </a>
                    <a href="{{ route('bitacora') }}" class="ds-link {{ request()->is('bitacora*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i>Bitácora
                    </a>
                </div>
            </div>
        @endif
    </nav>

    <div class="ds-sidebar-bottom">
        <a href="{{ route('perfil') }}" class="ds-link {{ request()->is('perfil*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>Mi perfil
        </a>
    </div>
</aside>

<div class="ds-sidebar-overlay" data-ds-sidebar-close></div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var sidebar = document.querySelector('.ds-sidebar');
        var overlay = document.querySelector('.ds-sidebar-overlay');
        if (!sidebar) return;

        function cerrarMenu() {
            sidebar.classList.remove('is-open');
            if (overlay) overlay.classList.remove('is-open');
        }

        document.querySelectorAll('[data-ds-sidebar-toggle]').forEach(function (boton) {
            boton.addEventListener('click', function () {
                sidebar.classList.toggle('is-open');
                if (overlay) overlay.classList.toggle('is-open');
            });
        });

        if (overlay) overlay.addEventListener('click', cerrarMenu);

        document.addEventListener('keydown', function (evento) {
            if (evento.key === 'Escape') cerrarMenu();
        });
    });
</script>
