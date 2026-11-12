<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS · Iniciar sesión</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dark-mode.css') }}" rel="stylesheet">

    <script>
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
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .login-theme-toggle .icono-sol { display: none; }
        html.dark .login-theme-toggle .icono-sol { display: block; }
        html.dark .login-theme-toggle .icono-luna { display: none; }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4 text-slate-700 sm:p-6">

<button type="button" data-theme-toggle
        class="login-theme-toggle fixed right-4 top-4 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition-colors hover:bg-slate-50"
        aria-label="Cambiar tema" title="Cambiar tema">
    <i class="bi bi-moon-stars icono-luna"></i>
    <i class="bi bi-sun icono-sol"></i>
</button>

<div class="grid w-full max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl md:grid-cols-2">

    <!-- panel institucional -->
    <section class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 p-10 text-white md:flex">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-teal-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-10 h-56 w-56 rounded-full bg-blue-500/20 blur-3xl"></div>

        <div class="relative">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <p class="text-[24px] font-extrabold tracking-tight">DAS</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-teal-300">Programación</p>
                </div>
            </div>

            <h2 class="mt-10 text-[26px] font-bold leading-snug">
                Sistema de Gestión<br>y Control Asistencial
            </h2>
            <p class="mt-3 max-w-xs text-[13.5px] leading-relaxed text-blue-100/80">
                Monitorea la programación mensual, el cumplimiento de horas y las tareas de la red asistencial comunal.
            </p>
        </div>

        <ul class="relative mt-10 space-y-2.5 text-[12.5px] text-blue-100/90">
            <li class="flex items-center gap-2.5">
                <i class="bi bi-check-circle-fill text-teal-300"></i>
                Seguimiento de cumplimiento por establecimiento
            </li>
            <li class="flex items-center gap-2.5">
                <i class="bi bi-check-circle-fill text-teal-300"></i>
                Alertas de tareas por vencer y brechas urgentes
            </li>
            <li class="flex items-center gap-2.5">
                <i class="bi bi-check-circle-fill text-teal-300"></i>
                Trazabilidad de cambios en bitácora
            </li>
        </ul>
    </section>

    <!-- formulario -->
    <section class="p-6 sm:p-10">
        <div class="mb-8 flex items-center gap-3 md:hidden">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </span>
            <div class="leading-tight">
                <p class="text-[19px] font-extrabold text-slate-900">DAS</p>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-blue-600">Programación</p>
            </div>
        </div>

        <h1 class="text-[22px] font-bold text-slate-900">Iniciar sesión</h1>
        <p class="mt-1 text-[13px] text-slate-500">Ingresa con tu correo institucional.</p>

        <!-- Mensajes del Sistema -->
        @if(session('error'))
            <div id="mensajeError" class="mt-6 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-[12.5px] text-rose-800" role="alert">
                <i class="bi bi-exclamation-triangle-fill mt-0.5 flex-shrink-0"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div id="mensajeExito" class="mt-6 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-[12.5px] text-emerald-800" role="alert">
                <i class="bi bi-check-circle-fill mt-0.5 flex-shrink-0"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="mt-6 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-[12.5px] text-rose-800" role="alert">
                <i class="bi bi-exclamation-circle-fill mt-0.5 flex-shrink-0"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="mt-7 space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Correo electrónico</label>
                <div class="relative">
                    <i class="bi bi-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-[13.5px] text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        placeholder="ejemplo@das.cl"
                        value="{{ old('email') }}"
                        maxlength="100"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Contraseña</label>
                <div class="relative">
                    <i class="bi bi-shield-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-[13.5px] text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        placeholder="Tu contraseña"
                        maxlength="100"
                        required
                    >
                </div>
                <p class="mt-1.5 text-[11.5px] text-slate-400">
                    Si es tu primer ingreso, tu contraseña es tu RUT (ej. 12345678-9).
                </p>
            </div>

            <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-[13.5px] font-semibold text-white shadow-sm transition-all hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                <i class="bi bi-box-arrow-in-right"></i>
                Iniciar sesión
            </button>
        </form>

        <p class="mt-8 border-t border-slate-100 pt-5 text-center text-[11.5px] text-slate-400">
            Dirección de Administración de Salud &copy; {{ date('Y') }}
        </p>
    </section>
</div>

<script>
    document.querySelectorAll('[data-theme-toggle]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            var oscuro = document.documentElement.classList.toggle('dark');
            localStorage.setItem('das-theme', oscuro ? 'dark' : 'light');
        });
    });

    setTimeout(function () {
        document.querySelectorAll('#mensajeError, #mensajeExito').forEach(function (mensaje) {
            mensaje.style.transition = 'opacity 0.4s ease';
            mensaje.style.opacity = '0';
            setTimeout(function () {
                mensaje.remove();
            }, 400);
        });
    }, 3500);
</script>
</body>
</html>
