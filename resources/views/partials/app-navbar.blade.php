@php($usuarioActual = Auth::user())
<header class="das-topbar sticky top-0 z-30 flex h-[70px] items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" data-sidebar-toggle
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden"
                aria-label="Abrir menú">
            <i class="bi bi-list text-lg"></i>
        </button>

        <div class="min-w-0">
            <p class="truncate text-[13.5px] font-semibold text-slate-700">Red Asistencial Comunal</p>
            <p class="truncate text-[11.5px] text-slate-400">Programación Asistencial</p>
        </div>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        <span id="das-reloj" class="font-mono-das hidden rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[12.5px] font-semibold text-slate-600 sm:block">--:--</span>

        <button type="button" data-theme-toggle
                class="theme-toggle inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-50"
                aria-label="Cambiar tema" title="Cambiar tema">
            <i class="bi bi-moon-stars icono-luna"></i>
            <i class="bi bi-sun icono-sol"></i>
        </button>

        @if($usuarioActual)
            {{-- Campana de notificaciones (cada rol ve las suyas) --}}
            <div class="relative">
                <button type="button" data-dropdown-toggle="menu-notificaciones"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-50"
                        aria-label="Notificaciones" aria-expanded="false">
                    <i class="bi bi-bell"></i>
                    @if(($notifNoLeidas ?? 0) > 0)
                        <span class="absolute -right-1 -top-1 inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full border-2 border-white bg-rose-500 px-1 text-[10px] font-bold text-white">
                            {{ $notifNoLeidas > 9 ? '9+' : $notifNoLeidas }}
                        </span>
                    @endif
                </button>

                <div id="menu-notificaciones" data-dropdown
                     class="das-dropdown absolute right-0 mt-2 hidden w-[360px] max-w-[92vw] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                        <strong class="text-[13.5px] text-slate-800">Notificaciones</strong>
                        @if(($notifNoLeidas ?? 0) > 0)
                            <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-[11px] font-semibold text-teal-700">
                                {{ $notifNoLeidas }} sin leer
                            </span>
                        @endif
                    </div>

                    @forelse($notifRecientes ?? [] as $notif)
                        @php($estilo = $notif->estilo())
                        <form action="{{ route('notificaciones.leer', $notif) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-start gap-3 border-b border-slate-100 px-4 py-3 text-left transition-colors hover:bg-slate-50 {{ $notif->leida_at ? '' : 'bg-teal-50/40' }}">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full {{ $estilo['tono'] }}">
                                    <i class="bi {{ $estilo['icono'] }}"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block truncate text-[13px] font-semibold text-slate-700">{{ $notif->titulo }}</span>
                                    <span class="block text-[12px] leading-snug text-slate-500">{{ $notif->mensaje }}</span>
                                    <span class="block text-[11px] text-slate-400">{{ $notif->created_at->locale('es')->diffForHumans() }}</span>
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="px-4 py-7 text-center text-[13px] text-slate-500">
                            <i class="bi bi-bell-slash mb-1.5 block text-2xl text-slate-300"></i>
                            No tienes notificaciones.
                        </div>
                    @endforelse

                    <div class="flex items-center justify-between bg-slate-50 px-4 py-2.5">
                        @if(($notifNoLeidas ?? 0) > 0)
                            <form action="{{ route('notificaciones.leer-todas') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[12.5px] font-semibold text-blue-600 hover:underline">Marcar todas como leídas</button>
                            </form>
                        @else
                            <span></span>
                        @endif
                        <a href="{{ route('notificaciones.index') }}" class="text-[12.5px] font-semibold text-blue-600 hover:underline">Ver todas</a>
                    </div>
                </div>
            </div>
        @endif

        <div class="flex items-center gap-2 border-l border-slate-200 pl-2 sm:pl-3">
            @if($usuarioActual?->foto_perfil)
                <img src="{{ asset('storage/' . $usuarioActual->foto_perfil) }}" class="h-9 w-9 rounded-full object-cover" alt="Foto de perfil">
            @else
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                    <i class="bi bi-person-circle text-lg"></i>
                </span>
            @endif

            <span class="hidden leading-tight md:block">
                <span class="block text-[13px] font-semibold text-slate-700">{{ $usuarioActual->nombre ?? $usuarioActual->usuario ?? 'Usuario' }}</span>
                <span class="block text-[11px] text-slate-400">{{ $usuarioActual->rol ?? 'Usuario' }}</span>
            </span>

            <form action="{{ route('logout') }}" method="POST" class="ml-1">
                @csrf
                <button type="submit"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-[12.5px] font-semibold text-slate-600 transition-colors hover:bg-slate-50"
                        title="Cerrar sesión">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="hidden sm:inline">Salir</span>
                </button>
            </form>
        </div>
    </div>
</header>
