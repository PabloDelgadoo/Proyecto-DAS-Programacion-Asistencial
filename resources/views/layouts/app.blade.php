<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DAS') · Programación Asistencial</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dark-mode.css') }}" rel="stylesheet">

    <script>
        // aplica el tema antes de pintar para evitar el parpadeo
        (function () {
            var guardado = localStorage.getItem('das-theme');
            var oscuro = guardado ? guardado === 'dark'
                : window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (oscuro) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        :root {
            --accent: #0d9488;
            --accent-hover: #0f766e;
            --sidebar-bg: #0f172a;
            --sidebar-border: #1e293b;
            --main-bg: #f1f5f9;
        }

        .theme-toggle .icono-sol { display: none; }
        html.dark .theme-toggle .icono-sol { display: block; }
        html.dark .theme-toggle .icono-luna { display: none; }

        .das-scroll::-webkit-scrollbar { width: 6px; }
        .das-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, .35); border-radius: 999px; }

        [data-modal].hidden { display: none; }
        body.modal-abierto { overflow: hidden; }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-700 antialiased">

@include('partials.app-sidebar')

<div class="min-h-screen lg:pl-64">
    @include('partials.app-navbar')

    <main class="mx-auto w-full max-w-[1400px] px-4 py-6 sm:px-6 lg:px-8">
        @php
            $numeroSeccion = trim($__env->yieldContent('section_number')) ?: '01';
            $nombreSeccion = trim($__env->yieldContent('section_name')) ?: 'Operación';
        @endphp

        <div class="das-crumbs mb-6 flex flex-wrap items-center gap-2 text-[13px] text-slate-500">
            <span class="font-semibold text-slate-400">{{ $numeroSeccion }}</span>
            <span>{{ $nombreSeccion }}</span>
            <span class="text-slate-300">›</span>
            <span class="font-semibold text-slate-800">@yield('title', 'Panel')</span>
        </div>

        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-[24px] font-bold leading-tight text-slate-900">@yield('title', 'Panel')</h1>
                @hasSection('subtitle')
                    <p class="mt-1 text-[13.5px] text-slate-500">@yield('subtitle')</p>
                @endif
            </div>

            @hasSection('actions')
                <div class="flex flex-wrap items-center gap-2">
                    @yield('actions')
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="das-toast-success mb-4 flex items-start gap-3 rounded-xl border-l-4 border-emerald-500 bg-emerald-50 p-4 text-[13px] text-emerald-800 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill mt-0.5"></i>
                <div class="flex-1">{{ session('success') }}</div>
                <button type="button" class="text-emerald-700/70 hover:text-emerald-700" data-dismiss-alert aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="das-toast-error mb-4 flex items-start gap-3 rounded-xl border-l-4 border-rose-500 bg-rose-50 p-4 text-[13px] text-rose-800 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill mt-0.5"></i>
                <div class="flex-1">{{ session('error') }}</div>
                <button type="button" class="text-rose-700/70 hover:text-rose-700" data-dismiss-alert aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="das-toast-error mb-4 flex items-start gap-3 rounded-xl border-l-4 border-rose-500 bg-rose-50 p-4 text-[13px] text-rose-800 shadow-sm" role="alert">
                <i class="bi bi-exclamation-circle-fill mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-semibold">Revisa los siguientes datos:</p>
                    <ul class="mt-1 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    // tema claro/oscuro
    document.querySelectorAll('[data-theme-toggle]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            var oscuro = document.documentElement.classList.toggle('dark');
            localStorage.setItem('das-theme', oscuro ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('das-theme-change', { detail: { dark: oscuro } }));
        });
    });

    // menú lateral en pantallas pequeñas
    var sidebar = document.getElementById('das-sidebar');
    var overlay = document.getElementById('das-sidebar-overlay');

    function cerrarMenu() {
        if (!sidebar) return;
        sidebar.classList.add('-translate-x-full');
        if (overlay) overlay.classList.add('hidden');
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            if (!sidebar) return;
            sidebar.classList.toggle('-translate-x-full');
            if (overlay) overlay.classList.toggle('hidden');
        });
    });

    if (overlay) {
        overlay.addEventListener('click', cerrarMenu);
    }

    // menús desplegables (notificaciones, usuario)
    document.querySelectorAll('[data-dropdown-toggle]').forEach(function (boton) {
        boton.addEventListener('click', function (evento) {
            evento.stopPropagation();
            var menu = document.getElementById(boton.getAttribute('data-dropdown-toggle'));
            if (!menu) return;

            document.querySelectorAll('[data-dropdown]').forEach(function (otro) {
                if (otro !== menu) otro.classList.add('hidden');
            });

            menu.classList.toggle('hidden');
            boton.setAttribute('aria-expanded', menu.classList.contains('hidden') ? 'false' : 'true');
        });
    });

    document.addEventListener('click', function (evento) {
        if (evento.target.closest('[data-dropdown]') || evento.target.closest('[data-dropdown-toggle]')) return;

        document.querySelectorAll('[data-dropdown]').forEach(function (menu) {
            menu.classList.add('hidden');
        });
        document.querySelectorAll('[data-dropdown-toggle]').forEach(function (boton) {
            boton.setAttribute('aria-expanded', 'false');
        });
    });

    // alertas de sesión que se cierran solas
    document.querySelectorAll('.das-toast-success, .das-toast-error').forEach(function (alerta) {
        var cerrar = function () {
            alerta.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            setTimeout(function () { alerta.remove(); }, 300);
        };

        var boton = alerta.querySelector('[data-dismiss-alert]');
        if (boton) boton.addEventListener('click', cerrar);

        setTimeout(cerrar, 5000);
    });

    // modales con javascript propio (sin bootstrap)
    function abrirModal(id) {
        var modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-abierto');

        var foco = modal.querySelector('input:not([type="hidden"]), select, textarea, button');
        if (foco) foco.focus();
    }

    function cerrarModal(modal) {
        if (!modal) return;

        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');

        if (!document.querySelector('[data-modal]:not(.hidden)')) {
            document.body.classList.remove('modal-abierto');
        }
    }

    document.querySelectorAll('[data-modal-open]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            abrirModal(boton.getAttribute('data-modal-open'));
        });
    });

    document.querySelectorAll('[data-modal]').forEach(function (modal) {
        modal.querySelectorAll('[data-modal-close]').forEach(function (boton) {
            boton.addEventListener('click', function () { cerrarModal(modal); });
        });

        if (modal.hasAttribute('data-modal-backdrop')) {
            modal.addEventListener('click', function (evento) {
                if (evento.target === modal) cerrarModal(modal);
            });
        }
    });

    document.addEventListener('keydown', function (evento) {
        if (evento.key !== 'Escape') return;

        var abierto = document.querySelector('[data-modal]:not(.hidden)');
        if (abierto) cerrarModal(abierto);
    });

    // reloj del sistema en horario de Chile
    var reloj = document.getElementById('das-reloj');

    if (reloj) {
        var formato = new Intl.DateTimeFormat('es-CL', {
            timeZone: 'America/Santiago',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        });

        var actualizarReloj = function () {
            reloj.textContent = formato.format(new Date());
        };

        actualizarReloj();
        setInterval(actualizarReloj, 15000);
    }
</script>

@stack('scripts')
</body>
</html>
