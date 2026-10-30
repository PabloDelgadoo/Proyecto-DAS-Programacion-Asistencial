{{-- Menú lateral compartido: la pestaña activa se marca sola según la URL --}}
@php($esAdminMenu = Auth::user()?->rol === 'Administrador')
<aside class="ds-sidebar">
    <div class="ds-sidebar-top">
        <a href="{{ route('dashboard') }}" class="ds-sidebar-marca">
            <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#00bfa5" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <div>DAS<span>Programación</span></div>
        </a>

        <p class="ds-sidebar-titulo">Menú principal</p>

        @if($esAdminMenu)
            <a href="{{ route('dashboard') }}" class="ds-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
            <a href="{{ route('usuarios') }}" class="ds-link {{ request()->is('usuarios*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>Usuarios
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
            <a href="{{ route('bitacora') }}" class="ds-link {{ request()->is('bitacora*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>Bitácora
            </a>
            <a href="{{ route('asignacion-horas.index') }}" class="ds-link {{ request()->is('asignacion-horas*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>Asignación de Tareas
            </a>
            <a href="{{ route('notificaciones.index') }}" class="ds-link {{ request()->is('notificaciones*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>Notificaciones
                @if(($notifNoLeidas ?? 0) > 0)
                    <span class="ds-link-contador">{{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}</span>
                @endif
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
            <a href="{{ route('bitacora') }}" class="ds-link {{ request()->is('bitacora*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>Bitácora
            </a>
        @endif
    </div>

    <div class="ds-sidebar-bottom">
        <a href="{{ route('perfil') }}" class="ds-link {{ request()->is('perfil*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>Mi perfil
        </a>
    </div>
</aside>
