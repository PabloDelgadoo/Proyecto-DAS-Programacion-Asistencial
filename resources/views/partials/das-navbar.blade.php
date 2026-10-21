{{-- Barra superior compartida --}}
<nav class="ds-topbar">
    <span class="ds-topbar-titulo">Red Asistencial Comunal</span>
    <div class="ds-user">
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
