@php($esAdminMenu = Auth::user()?->rol === 'Administrador')
<aside id="das-sidebar"
       class="das-scroll fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-[#1e293b] bg-[#0f172a] px-3 py-5 transition-transform duration-200 lg:translate-x-0"
       style="background: var(--sidebar-bg); border-color: var(--sidebar-border);">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 pb-6 text-white">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400 ring-1 ring-teal-500/30">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </span>
        <span class="leading-tight">
            <span class="block text-[20px] font-bold tracking-tight">DAS</span>
            <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-teal-400">Programación</span>
        </span>
    </a>

    <nav class="flex-1 space-y-6">
        <div>
            <p class="mb-2 flex items-center gap-2 px-3 text-[10.5px] font-extrabold uppercase tracking-[0.14em] text-slate-500">
                <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[9.5px] text-teal-400">01</span>
                Operación
            </p>

            <div class="space-y-1">
                @if($esAdminMenu)
                    <a href="{{ route('dashboard') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('dashboard*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-speedometer2 w-4 text-center"></i> Dashboard
                    </a>

                    <a href="{{ route('asignacion-horas.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('asignacion-horas*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-clock-history w-4 text-center"></i> Asignación de Tareas
                    </a>

                    <a href="{{ route('programacion-anual.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('programacion-anual*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-calendar3 w-4 text-center"></i> Programación anual
                    </a>

                    <a href="{{ route('agendas.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('agendas*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-calendar-week w-4 text-center"></i> Agendas
                    </a>
                @endif

                @if(Auth::user()?->rol === 'Usuario')
                    <a href="{{ route('mis-consultas') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('mis-consultas*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-clipboard-check w-4 text-center"></i> Mis consultas
                    </a>
                    {{-- El usuario solo ve sus propias tareas y su propia actividad --}}
                    <a href="{{ route('asignacion-horas.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('asignacion-horas*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-clock-history w-4 text-center"></i> Asignación de Tareas
                    </a>
                    <a href="{{ route('mi-cumplimiento') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('mi-cumplimiento*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-graph-up-arrow w-4 text-center"></i> Mi cumplimiento
                    </a>
                    <a href="{{ route('mi-agenda') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('mi-agenda*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-calendar-week w-4 text-center"></i> Mi agenda
                    </a>
                    <a href="{{ route('registro-diario.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('registro-diario*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-pencil-square w-4 text-center"></i> Registro diario
                    </a>
                    <a href="{{ route('notificaciones.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('notificaciones*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-bell w-4 text-center"></i> Notificaciones
                        @if(($notifNoLeidas ?? 0) > 0)
                            <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 text-[10.5px] font-bold text-white">
                                {{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('bitacora') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('bitacora*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-journal-text w-4 text-center"></i> Bitácora
                    </a>
                @endif
            </div>
        </div>

        @if($esAdminMenu)
            <div>
                <p class="mb-2 flex items-center gap-2 px-3 text-[10.5px] font-extrabold uppercase tracking-[0.14em] text-slate-500">
                    <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[9.5px] text-teal-400">02</span>
                    Administración
                </p>

                <div class="space-y-1">
                    <a href="{{ route('usuarios') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('usuarios*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-people w-4 text-center"></i> Usuarios
                    </a>
                    <a href="{{ route('establecimientos') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('establecimientos*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-building w-4 text-center"></i> Establecimientos
                    </a>
                    <a href="{{ route('actividades') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('actividades*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-list-check w-4 text-center"></i> Actividades
                    </a>
                    <a href="{{ route('roles') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('roles*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-shield-lock w-4 text-center"></i> Roles
                    </a>
                    <a href="{{ route('configuracion.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('configuracion*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-sliders w-4 text-center"></i> Configuración
                    </a>
                    <a href="{{ route('alertas.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('alertas*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-bell-fill w-4 text-center"></i> Alertas
                    </a>
                </div>
            </div>

            <div>
                <p class="mb-2 flex items-center gap-2 px-3 text-[10.5px] font-extrabold uppercase tracking-[0.14em] text-slate-500">
                    <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[9.5px] text-teal-400">03</span>
                    Control
                </p>

                <div class="space-y-1">
                    <a href="{{ route('notificaciones.index') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('notificaciones*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-bell w-4 text-center"></i> Notificaciones
                        @if(($notifNoLeidas ?? 0) > 0)
                            <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 text-[10.5px] font-bold text-white">
                                {{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('bitacora') }}"
                       class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('bitacora*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                        <i class="bi bi-journal-text w-4 text-center"></i> Bitácora
                    </a>
                </div>
            </div>
        @endif
    </nav>

    <div class="mt-auto border-t border-[#1e293b] pt-3">
        <a href="{{ route('perfil') }}"
           class="flex h-10 items-center gap-3 rounded-lg px-3 text-[13.5px] transition-colors {{ request()->is('perfil*') ? 'bg-slate-800 font-semibold text-teal-400' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
            <i class="bi bi-person-circle w-4 text-center"></i> Mi perfil
        </a>
    </div>
</aside>

<div id="das-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>
