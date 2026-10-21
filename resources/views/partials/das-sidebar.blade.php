{{-- Sidebar compartido: la pestaña activa se marca sola según la URL --}}
@php($esAdminMenu = Auth::user()?->rol === 'Administrador')
<aside class="ds-sidebar">
<<<<<<< HEAD
    @if($esAdminMenu)
        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
=======
    <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>
    @if($esAdminMenu)
>>>>>>> b2cd6ceffcfe8cd4e705bc4ff01b238f9060b6ad
        <a href="{{ route('usuarios') }}" class="{{ request()->is('usuarios*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>Usuarios
        </a>
        <a href="{{ route('roles') }}" class="{{ request()->is('roles*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock me-2"></i>Roles
        </a>
        <a href="{{ route('bitacora') }}" class="{{ request()->is('bitacora*') ? 'active' : '' }}">
            <i class="bi bi-journal-text me-2"></i>Bitácora
        </a>
<<<<<<< HEAD
        <a href="{{ route('asignacion-horas.index') }}" class="{{ request()->is('asignacion-horas*') ? 'active' : '' }}">
            <i class="bi bi-clock-history me-2"></i>Asignación de Horas
        </a>
    @endif
    @if(Auth::user()?->rol === 'Usuario')
        <a href="{{ route('mis-consultas') }}" class="{{ request()->is('mis-consultas*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check me-2"></i>Mis consultas
        </a>
=======
>>>>>>> b2cd6ceffcfe8cd4e705bc4ff01b238f9060b6ad
    @endif
    <a href="{{ route('perfil') }}" class="{{ request()->is('perfil*') ? 'active' : '' }}">
        <i class="bi bi-person me-2"></i>Mi perfil
    </a>
<<<<<<< HEAD
=======
    <a href="{{ route('asignacion-horas.index') }}" class="{{ request()->is('asignacion-horas*') ? 'active' : '' }}">
        <i class="bi bi-clock-history me-2"></i>Asignación de Horas
    </a>
>>>>>>> b2cd6ceffcfe8cd4e705bc4ff01b238f9060b6ad
</aside>
