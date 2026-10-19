{{-- Barra superior compartida --}}
<nav class="ds-topbar">
    <a href="{{ route('dashboard') }}" class="ds-brand">DAS</a>
    <div class="ds-user">
        @if(Auth::user()?->foto_perfil)
            <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" class="ds-user-photo" alt="Foto de perfil">
        @else
            <i class="bi bi-person-circle fs-3 text-secondary"></i>
        @endif
        <span>{{ Auth::user()->nombre ?? Auth::user()->usuario ?? 'Usuario' }}</span>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn ds-btn-salir btn-sm">
                <i class="bi bi-box-arrow-right"></i> Salir
            </button>
        </form>
    </div>
</nav>
