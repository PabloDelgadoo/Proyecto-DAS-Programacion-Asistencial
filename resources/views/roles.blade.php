@extends('layouts.app')

@php
    $resumen = $resumen ?? ['total' => 0, 'activos' => 0, 'inactivos' => 0, 'administrador' => 0, 'usuario' => 0];

    $claseBadge = 'inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase';

    $permisos = [
        ['grupo' => 'Operación', 'modulo' => 'Dashboard e indicadores', 'admin' => true, 'usuario' => false, 'detalle' => 'El rol Usuario es redirigido a Mis consultas.'],
        ['grupo' => 'Operación', 'modulo' => 'Asignación de tareas (ver)', 'admin' => true, 'usuario' => true, 'detalle' => 'El Usuario ve solo las tareas asignadas a su cuenta.'],
        ['grupo' => 'Operación', 'modulo' => 'Asignación de tareas (crear, editar, eliminar)', 'admin' => true, 'usuario' => false, 'detalle' => 'Solo el Administrador programa tareas y horarios.'],
        ['grupo' => 'Operación', 'modulo' => 'Mis consultas', 'admin' => true, 'usuario' => true, 'detalle' => 'Cada usuario ve las consultas asignadas a su cuenta.'],
        ['grupo' => 'Operación', 'modulo' => 'Mi cumplimiento', 'admin' => false, 'usuario' => true, 'detalle' => 'Horas, brecha, semáforo mensual y evolución de 12 meses del propio usuario.'],
        ['grupo' => 'Operación', 'modulo' => 'Bitácora', 'admin' => true, 'usuario' => true, 'detalle' => 'El Administrador ve toda la actividad; el Usuario, solo la suya.'],
        ['grupo' => 'Operación', 'modulo' => 'Mi perfil', 'admin' => true, 'usuario' => true, 'detalle' => 'Cada usuario edita sus propios datos y foto.'],

        ['grupo' => 'Administración', 'modulo' => 'Usuarios: ver y editar', 'admin' => true, 'usuario' => false, 'detalle' => 'Incluye asignar el rol de cada cuenta.'],
        ['grupo' => 'Administración', 'modulo' => 'Usuarios: crear y activar/desactivar', 'admin' => true, 'usuario' => false, 'detalle' => 'Las cuentas nuevas nacen activas con el RUT como contraseña.'],
        ['grupo' => 'Administración', 'modulo' => 'Catálogo profesional: importar y exportar', 'admin' => true, 'usuario' => false, 'detalle' => 'Carga masiva desde CSV/XLSX y descarga del catálogo completo.'],
        ['grupo' => 'Administración', 'modulo' => 'Establecimientos', 'admin' => true, 'usuario' => false, 'detalle' => 'Tipo, código, comuna, dirección y estado activo de cada establecimiento.'],
        ['grupo' => 'Administración', 'modulo' => 'Consultas asignadas', 'admin' => true, 'usuario' => false, 'detalle' => 'Asignar, actualizar y quitar consultas.'],
        ['grupo' => 'Administración', 'modulo' => 'Roles y permisos', 'admin' => true, 'usuario' => false, 'detalle' => 'Esta página.'],
        ['grupo' => 'Administración', 'modulo' => 'Configuración', 'admin' => true, 'usuario' => false, 'detalle' => 'Parámetros del sistema y umbrales.'],
        ['grupo' => 'Administración', 'modulo' => 'Alertas', 'admin' => true, 'usuario' => false, 'detalle' => 'Reglas automáticas y evaluación de cumplimiento.'],
        ['grupo' => 'Administración', 'modulo' => 'Notificaciones', 'admin' => true, 'usuario' => true, 'detalle' => 'Cada usuario ve los avisos que las alertas generan para su cuenta.'],
        ['grupo' => 'Administración', 'modulo' => 'Exportaciones (PDF y Excel)', 'admin' => true, 'usuario' => false, 'detalle' => 'Descarga de reportes de programación.'],
    ];

    $grupoAnterior = null;
@endphp

@section('title', 'Roles y permisos')
@section('section_number', '02')
@section('section_name', 'Administración')
@section('subtitle', 'Roles fijos del sistema y lo que puede hacer cada uno.')

@section('actions')
    <a href="{{ route('usuarios') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-people"></i> Gestionar usuarios
    </a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Resumen real de cuentas --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Usuarios registrados</p>
                    <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $resumen['total'] }}</span>
                </div>
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-[20px] text-indigo-600">
                    <i class="bi bi-people"></i>
                </span>
            </div>
            <p class="mt-4 text-[12px] text-slate-500">
                Cuentas activas: <strong class="font-semibold text-slate-700">{{ $resumen['activos'] }}</strong>
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Administradores</p>
                    <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $resumen['administrador'] }}</span>
                </div>
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-[20px] text-indigo-600">
                    <i class="bi bi-shield-shaded"></i>
                </span>
            </div>
            <p class="mt-4 text-[12px] text-slate-500">Acceso completo al sistema</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Usuarios estándar</p>
                    <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $resumen['usuario'] }}</span>
                </div>
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-[20px] text-teal-600">
                    <i class="bi bi-person-badge"></i>
                </span>
            </div>
            <p class="mt-4 text-[12px] text-slate-500">Solo sus tareas y consultas</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cuentas inactivas</p>
                    <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $resumen['inactivos'] > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $resumen['inactivos'] }}</span>
                </div>
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-[20px] text-amber-600">
                    <i class="bi bi-person-dash"></i>
                </span>
            </div>
            <p class="mt-4 text-[12px] text-slate-500">No pueden iniciar sesión</p>
        </div>
    </div>

    {{-- Roles del sistema --}}
    <div class="grid gap-4 lg:grid-cols-2">
        <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-[20px] text-indigo-600">
                        <i class="bi bi-shield-shaded"></i>
                    </span>
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-900">Administrador</h2>
                        <p class="mt-0.5 text-[12.5px] text-slate-500">Gestiona el sistema completo y las cuentas de la red.</p>
                    </div>
                </div>
                <span class="{{ $claseBadge }} shrink-0 border-indigo-200 bg-indigo-50 text-indigo-700">
                    {{ $resumen['administrador'] }} {{ $resumen['administrador'] === 1 ? 'cuenta' : 'cuentas' }}
                </span>
            </div>

            <div class="flex-1 px-6 py-4">
                <ul class="space-y-2.5 text-[13px] text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Acceso completo a todos los módulos del sistema.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Crea y edita usuarios, y define el rol de cada cuenta.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Programa tareas, consultas y metas por establecimiento.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Revisa alertas, bitácora, notificaciones y exportaciones.
                    </li>
                </ul>
            </div>

            <div class="border-t border-slate-100 px-6 py-3">
                <a href="{{ route('usuarios', ['rol' => 'Administrador']) }}"
                   class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-indigo-600 transition-colors hover:text-indigo-700">
                    Ver usuarios con este rol <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-[20px] text-teal-600">
                        <i class="bi bi-person-badge"></i>
                    </span>
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-900">Usuario</h2>
                        <p class="mt-0.5 text-[12.5px] text-slate-500">Profesional de la red APS con acceso a su propia programación.</p>
                    </div>
                </div>
                <span class="{{ $claseBadge }} shrink-0 border-slate-200 bg-slate-100 text-slate-600">
                    {{ $resumen['usuario'] }} {{ $resumen['usuario'] === 1 ? 'cuenta' : 'cuentas' }}
                </span>
            </div>

            <div class="flex-1 px-6 py-4">
                <ul class="space-y-2.5 text-[13px] text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Consulta las consultas y el avance asignados a su cuenta.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Revisa las tareas y horas programadas para su establecimiento.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-check-circle-fill mt-0.5 text-[13px] text-emerald-500"></i>
                        Edita sus datos personales y su foto de perfil.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-x-circle mt-0.5 text-[13px] text-slate-400"></i>
                        Sin acceso a usuarios, roles, configuración ni reportes globales.
                    </li>
                </ul>
            </div>

            <div class="border-t border-slate-100 px-6 py-3">
                <a href="{{ route('usuarios', ['rol' => 'Usuario']) }}"
                   class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-indigo-600 transition-colors hover:text-indigo-700">
                    Ver usuarios con este rol <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Cuentas y rol asignado --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-[15px] font-bold text-slate-900">Cuentas y rol asignado</h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Cambia el rol de cada cuenta. El sistema siempre debe conservar un administrador activo.
                </p>
            </div>
            <span class="{{ $claseBadge }} shrink-0 border-slate-200 bg-slate-100 text-slate-600">
                {{ $usuarios->count() }} {{ $usuarios->count() === 1 ? 'cuenta' : 'cuentas' }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3 text-left">Profesional</th>
                        <th class="px-6 py-3 text-left">Establecimiento</th>
                        <th class="px-6 py-3 text-left">Estado</th>
                        <th class="px-6 py-3 text-left">Rol actual</th>
                        <th class="px-6 py-3 text-left">Cambiar rol</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse($usuarios as $usuario)
                        @php($esMiCuenta = (int) $usuario->id === (int) Auth::id())

                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-3.5">
                                <p class="font-semibold text-slate-800">
                                    {{ $usuario->nombre }} {{ $usuario->apellido }}
                                </p>
                                <p class="text-[11.5px] text-slate-500">
                                    {{ $usuario->usuario }}{{ $usuario->email ? ' · ' . $usuario->email : '' }}
                                </p>
                            </td>

                            <td class="px-6 py-3.5 text-[12.5px] text-slate-600">
                                {{ $usuario->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                            </td>

                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-md border px-2 py-1 text-[10.5px] font-extrabold uppercase tracking-wide
                                    {{ $usuario->estado ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">
                                    <i class="bi {{ $usuario->estado ? 'bi-check-circle-fill' : 'bi-person-dash' }}"></i>
                                    {{ $usuario->estado ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>

                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-md border px-2 py-1 text-[10.5px] font-extrabold uppercase tracking-wide
                                    {{ $usuario->rol === 'Administrador' ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                    <i class="bi {{ $usuario->rol === 'Administrador' ? 'bi-shield-shaded' : 'bi-person-badge' }}"></i>
                                    {{ $usuario->rol }}
                                </span>
                            </td>

                            <td class="px-6 py-3.5">
                                @if($esMiCuenta)
                                    <span class="inline-flex items-center gap-1 text-[12px] text-slate-400">
                                        <i class="bi bi-lock"></i> Tu cuenta
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('roles.actualizar', $usuario) }}"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="rol" aria-label="Rol de {{ $usuario->nombre }}"
                                                class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[12.5px] font-semibold text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                                            <option value="Administrador" @selected($usuario->rol === 'Administrador')>Administrador</option>
                                            <option value="Usuario" @selected($usuario->rol === 'Usuario')>Usuario</option>
                                        </select>
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-3 py-1.5 text-[12px] font-semibold text-white transition-colors hover:bg-teal-700">
                                            <i class="bi bi-check2"></i> Guardar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-[13px] text-slate-500">
                                Todavía no hay cuentas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Matriz de permisos --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                <i class="bi bi-table text-indigo-500"></i>
                Matriz de permisos
            </h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">Reglas que aplica el sistema en cada módulo, según el rol de la cuenta.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3 text-left">Módulo o acción</th>
                        <th class="w-[140px] px-6 py-3 text-center">Administrador</th>
                        <th class="w-[140px] px-6 py-3 text-center">Usuario</th>
                        <th class="px-6 py-3 text-left">Alcance</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @foreach($permisos as $permiso)
                        @if($permiso['grupo'] !== $grupoAnterior)
                            <tr class="border-b border-slate-200 bg-slate-50">
                                <td colspan="4" class="px-6 py-2.5 text-[10.5px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                                    {{ $permiso['grupo'] }}
                                </td>
                            </tr>
                            @php($grupoAnterior = $permiso['grupo'])
                        @endif

                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-3 font-medium text-slate-700">{{ $permiso['modulo'] }}</td>
                            <td class="px-6 py-3 text-center">
                                @if($permiso['admin'])
                                    <i class="bi bi-check-circle-fill text-[16px] text-emerald-500"></i>
                                    <span class="sr-only">Permitido</span>
                                @else
                                    <i class="bi bi-dash-circle text-[16px] text-slate-400"></i>
                                    <span class="sr-only">No permitido</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-center">
                                @if($permiso['usuario'])
                                    <i class="bi bi-check-circle-fill text-[16px] text-emerald-500"></i>
                                    <span class="sr-only">Permitido</span>
                                @else
                                    <i class="bi bi-dash-circle text-[16px] text-slate-400"></i>
                                    <span class="sr-only">No permitido</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-[12.5px] text-slate-500">{{ $permiso['detalle'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Nota sobre alcance del módulo --}}
    <div class="rounded-2xl border border-indigo-200 bg-indigo-50 px-5 py-4">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-[16px] text-indigo-600">
                <i class="bi bi-info-circle"></i>
            </span>
            <div>
                <p class="text-[13.5px] font-bold text-indigo-800">Los roles están definidos por el sistema</p>
                <p class="mt-1 text-[12.5px] leading-relaxed text-indigo-700">
                    El sistema usa dos roles fijos, Administrador y Usuario, que cubren los permisos diferenciados exigidos para la
                    programación asistencial. El rol se cambia por cuenta en la tabla <strong>Cuentas y rol asignado</strong> de esta
                    página o desde <strong>Usuarios → Editar</strong>; el sistema impide dejar la aplicación sin un administrador activo.
                    Agregar un rol nuevo implica definir su matriz de permisos y las validaciones correspondientes en el código,
                    por eso esta página no permite crearlos.
                </p>
                <a href="{{ route('usuarios') }}"
                   class="mt-2 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-indigo-700 underline-offset-2 transition-colors hover:text-indigo-800 hover:underline">
                    Ir a Usuarios para asignar roles <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
