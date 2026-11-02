{{-- Barra superior compartida --}}
<nav class="ds-topbar">
    <div class="ds-topbar-izq">
        <button type="button" class="ds-menu-btn" data-ds-sidebar-toggle aria-label="Abrir menú">
            <i class="bi bi-list"></i>
        </button>
        <span class="ds-topbar-titulo">Red Asistencial Comunal</span>
    </div>
    <div class="ds-user">
        {{-- Tema claro/oscuro --}}
        <button type="button" class="ds-campana ds-tema" data-theme-toggle
                aria-label="Cambiar tema" title="Cambiar tema">
            <i class="bi bi-moon-stars icono-luna"></i>
            <i class="bi bi-sun icono-sol"></i>
        </button>

        @if(Auth::user()?->rol === 'Administrador')
            {{-- Campana de notificaciones --}}
            <div class="dropdown">
                <button type="button" class="ds-campana" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                        aria-expanded="false" aria-label="Notificaciones" title="Notificaciones">
                    <i class="bi bi-bell"></i>
                    @if(($notifNoLeidas ?? 0) > 0)
                        <span class="ds-campana-contador">{{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}</span>
                    @endif
                </button>

                <div class="dropdown-menu dropdown-menu-end ds-notif-menu p-0">
                    <div class="ds-notif-cabecera">
                        <strong>Notificaciones</strong>
                        @if(($notifNoLeidas ?? 0) > 0)
                            <span class="ds-notif-nuevas">{{ $notifNoLeidas }} sin leer</span>
                        @endif
                    </div>

                    @forelse($notifRecientes ?? [] as $notif)
                        @php($estilo = $notif->estilo())
                        <form action="{{ route('notificaciones.leer', $notif) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="ds-notif-item {{ $notif->leida_at ? '' : 'no-leida' }}">
                                <span class="ds-notif-icono {{ $estilo['tono'] }}"><i class="bi {{ $estilo['icono'] }}"></i></span>
                                <span class="ds-notif-texto">
                                    <span class="ds-notif-titulo">{{ $notif->titulo }}</span>
                                    <span class="ds-notif-mensaje">{{ $notif->mensaje }}</span>
                                    <span class="ds-notif-tiempo">{{ $notif->created_at->locale('es')->diffForHumans() }}</span>
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="ds-notif-vacio">
                            <i class="bi bi-bell-slash"></i>
                            No tienes notificaciones.
                        </div>
                    @endforelse

                    <div class="ds-notif-pie">
                        @if(($notifNoLeidas ?? 0) > 0)
                            <form action="{{ route('notificaciones.leer-todas') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="ds-notif-accion">Marcar todas como leídas</button>
                            </form>
                        @else
                            <span></span>
                        @endif
                        <a href="{{ route('notificaciones.index') }}" class="ds-notif-accion">Ver todas</a>
                    </div>
                </div>
            </div>
        @endif

        @if(Auth::user()?->foto_perfil)
            <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" class="ds-user-photo" alt="Foto de perfil">
        @else
            <i class="bi bi-person-circle fs-4 text-secondary"></i>
        @endif
        <span>{{ Auth::user()->nombre ?? Auth::user()->usuario ?? 'Usuario' }}</span>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn ds-btn-salir btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>Salir
            </button>
        </form>
    </div>
</nav>
