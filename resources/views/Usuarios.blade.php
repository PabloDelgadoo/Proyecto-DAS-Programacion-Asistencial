@extends('layouts.app')

@php
    $esAdmin = Auth::user()?->rol === 'Administrador';
    $usuarios = $usuarios ?? collect();
    $establecimientos = $establecimientos ?? collect();
    $rol = $rol ?? null;
    $hayFiltros = $hayFiltros ?? false;

    // Códigos usados en disponibilidad (se guardan en el JSON del usuario).
    $diasSemana = ['lun' => 'Lun', 'mar' => 'Mar', 'mie' => 'Mié', 'jue' => 'Jue', 'vie' => 'Vie', 'sab' => 'Sáb', 'dom' => 'Dom'];

    $profesionesAps = [
        'Médico/a', 'Enfermero/a', 'Matrón/a', 'Kinesiólogo/a', 'Nutricionista',
        'Psicólogo/a', 'Odontólogo/a', 'Asistente social', 'Químico farmacéutico',
        'Terapeuta ocupacional', 'Fonoaudiólogo/a', 'Podólogo/a',
        'Técnico/a en enfermería (TENS)', 'Administrativo/a',
    ];

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBadge = 'inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase';
    $claseBotonSecundario = 'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50';
@endphp

@section('title', 'Gestión de usuarios')
@section('section_number', '02')
@section('section_name', 'Administración')
@section('subtitle', 'Administra usuarios, establecimientos y consultas asignadas.')

@section('actions')
    @if($esAdmin)
        <a href="{{ route('usuarios.exportar') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
            <i class="bi bi-download"></i> Exportar catálogo
        </a>
        <button type="button" data-modal-open="importarCatalogo"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
            <i class="bi bi-upload"></i> Importar catálogo
        </button>
        <button type="button" data-modal-open="crearUsuario"
                class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
            <i class="bi bi-person-plus"></i> Nuevo usuario
        </button>
    @endif
@endsection

@section('content')
@if(session('import_errores'))
    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-[13px] text-rose-800 shadow-sm" role="alert">
        <p class="flex items-center gap-2 font-bold">
            <i class="bi bi-exclamation-triangle-fill"></i>
            La importación no se aplicó: {{ session('import_total', count(session('import_errores'))) }}
            {{ (int) session('import_total', count(session('import_errores'))) === 1 ? 'fila con errores' : 'filas con errores' }}
        </p>
        <p class="mt-1 text-[12.5px] text-rose-700">
            No se guardó ningún cambio. Corrige el archivo y vuelve a importarlo.
        </p>
        <ul class="mt-2 max-h-64 list-disc space-y-1 overflow-y-auto pl-5 font-mono text-[12px]">
            @foreach(session('import_errores') as $errorImportacion)
                <li>{{ $errorImportacion }}</li>
            @endforeach
        </ul>
        @if((int) session('import_total', 0) > count(session('import_errores')))
            <p class="mt-2 text-[12px] font-semibold text-rose-700">
                Se muestran las primeras {{ count(session('import_errores')) }} filas con problemas.
            </p>
        @endif
    </div>
@endif

<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div>
            <h2 class="flex flex-wrap items-center gap-2 text-[15px] font-bold text-slate-900">
                <i class="bi bi-people text-indigo-500"></i>
                Usuarios registrados
                @if($rol)
                    <span class="{{ $claseBadge }} border-indigo-200 bg-indigo-50 text-indigo-700">Rol: {{ $rol }}</span>
                @endif
            </h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">
                {{ $usuarios->count() }} {{ $usuarios->count() === 1 ? 'usuario registrado' : 'usuarios registrados' }}@if($rol) con rol {{ $rol }}@elseif($hayFiltros) que coinciden con los filtros @endif
            </p>
        </div>

        @if($rol)
            <a href="{{ route('usuarios') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                <i class="bi bi-x-lg"></i> Ver todos
            </a>
        @endif
    </div>

    {{-- Buscador y filtro por establecimiento --}}
    <form method="GET" action="{{ route('usuarios') }}" class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
        @if($rol)
            <input type="hidden" name="rol" value="{{ $rol }}">
        @endif

        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-[220px] flex-1">
                <label class="{{ $claseLabel }}">Buscar por nombre</label>
                <div class="relative">
                    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[13px] text-slate-400"></i>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" maxlength="100"
                           placeholder="Ej. Juan Pérez" class="{{ $claseInput }} pl-9">
                </div>
            </div>

            <div class="min-w-[220px] flex-1">
                <label class="{{ $claseLabel }}">Establecimiento</label>
                <select name="establecimiento_id" class="{{ $claseInput }}">
                    <option value="">Todos los establecimientos</option>
                    @foreach($establecimientos as $establecimiento)
                        <option value="{{ $establecimiento->id }}" @selected((string) request('establecimiento_id') === (string) $establecimiento->id)>
                            {{ $establecimiento->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>

                @if($hayFiltros)
                    <a href="{{ route('usuarios', $rol ? ['rol' => $rol] : []) }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                        <i class="bi bi-x-lg"></i> Limpiar
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="whitespace-nowrap px-6 py-3 text-left">Usuario</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">RUT</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Cuenta</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Rol</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Establecimiento</th>
                    <th class="min-w-[240px] px-6 py-3 text-left">Asignaciones</th>
                    <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                    @if($esAdmin)
                        <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                @if($usuarios->isEmpty())
                    <tr>
                        <td colspan="{{ $esAdmin ? 8 : 7 }}" class="px-6 py-12 text-center">
                            <div class="mx-auto flex max-w-xs flex-col items-center">
                                <span class="flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                                    <i class="bi bi-people"></i>
                                </span>
                                @php
                                    $busquedaActiva = request()->filled('buscar') || request()->filled('establecimiento_id');
                                @endphp
                                <p class="mt-3 text-[15px] font-bold text-slate-600">{{ $busquedaActiva ? 'Sin resultados' : ($rol ? 'Sin usuarios con este rol' : 'Sin usuarios registrados') }}</p>
                                <p class="text-[13px] text-slate-500">{{ $busquedaActiva ? 'Prueba con otro nombre o establecimiento.' : ($rol ? 'Ninguna cuenta tiene el rol ' . $rol . ' por ahora.' : 'Aún no hay usuarios en el sistema.') }}</p>
                            </div>
                        </td>
                    </tr>
                @else
                    @foreach($usuarios as $u)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2.5">
                                @if($u->foto_perfil)
                                    <img src="{{ asset('storage/' . $u->foto_perfil) }}" class="h-9 w-9 rounded-full object-cover" alt="Foto de {{ $u->nombre }}">
                                @else
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-[16px] text-slate-400">
                                        <i class="bi bi-person"></i>
                                    </span>
                                @endif
                                <span class="min-w-0">
                                    <span class="block font-semibold text-slate-800">{{ $u->nombre }} {{ $u->apellido }}</span>
                                    @if($u->profesion || $u->horas_semana)
                                        <span class="mt-0.5 flex flex-wrap items-center gap-x-1.5 text-[11.5px] text-slate-500">
                                            @if($u->profesion)
                                                <span>{{ $u->profesion }}</span>
                                            @endif
                                            @if($u->horas_semana)
                                                <span class="text-slate-300">·</span>
                                                <span class="font-mono-das">{{ $u->horas_semana }} h/sem</span>
                                            @endif
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </td>

                        <td class="font-mono-das px-6 py-4">{{ $u->rut }}</td>
                        <td class="px-6 py-4">{{ $u->usuario }}</td>

                        <td class="px-6 py-4">
                            <span class="{{ $claseBadge }} {{ $u->rol === 'Administrador' ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                {{ $u->rol }}
                            </span>
                        </td>

                        <td class="px-6 py-4">{{ $u->establecimientoAsignado?->nombre ?? $u->establecimiento ?? 'Sin establecimiento' }}</td>

                        <td class="px-6 py-4">
                            @foreach($u->asignacionesHoras as $asignacion)
                                <span class="mb-1 flex items-center gap-1.5 text-[12.5px] text-slate-600">
                                    <i class="bi bi-clock-history text-slate-400"></i>
                                    <span class="truncate">{{ $asignacion->actividad?->nombre ?? 'Sin tarea asignada' }}</span>
                                    <span class="font-mono-das shrink-0 rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10.5px] font-semibold text-slate-500">
                                        {{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}
                                    </span>
                                </span>
                            @endforeach

                            @foreach($u->consultas as $consulta)
                                <span class="mb-1 flex items-center gap-1.5 text-[12.5px] text-slate-600">
                                    <i class="bi bi-clipboard-check text-slate-400"></i>
                                    <span class="truncate">{{ $consulta->nombre ?? 'Consulta sin nombre' }}</span>
                                </span>
                            @endforeach

                            @if($u->asignacionesHoras->isEmpty() && $u->consultas->isEmpty())
                                <span class="text-[12.5px] text-slate-400">Sin asignaciones</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if((int)$u->estado === 1)
                                <span class="{{ $claseBadge }} border-emerald-200 bg-emerald-50 text-emerald-700">Activo</span>
                            @else
                                <span class="{{ $claseBadge }} border-rose-200 bg-rose-50 text-rose-700">Inactivo</span>
                            @endif
                        </td>

                        @if($esAdmin)
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap justify-center gap-1.5">
                                    <button type="button" data-modal-open="editarUsuario{{ $u->id }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button type="button" data-modal-open="gestionarConsultas{{ $u->id }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                        <i class="bi bi-clipboard-check"></i> Consultas
                                    </button>
                                    <button type="button" data-modal-open="restablecerPassword{{ $u->id }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-[12px] font-semibold text-amber-700 transition-colors hover:bg-amber-100">
                                        <i class="bi bi-key"></i> Restablecer contraseña
                                    </button>
                                    <button type="button" data-modal-open="quitarTarea{{ $u->id }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[12px] font-semibold text-rose-600 transition-colors hover:bg-rose-600 hover:text-white">
                                        <i class="bi bi-trash3"></i> Quitar tarea
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

@if($esAdmin)
    <datalist id="profesionesAps">
        @foreach($profesionesAps as $profesion)
            <option value="{{ $profesion }}"></option>
        @endforeach
    </datalist>

    @foreach($usuarios as $u)
        @php
            $edicionConError = $errors->any() && old('formulario') === 'editar_usuario'.$u->id;
            $valorEdicion = fn ($campo, $actual) => $edicionConError ? old($campo, $actual) : $actual;

            $diasEdicion = $edicionConError
                ? (array) old('disponibilidad_dias', [])
                : (array) ($u->disponibilidad['dias'] ?? []);
            $horarioEdicion = $valorEdicion('disponibilidad_horario', $u->disponibilidad['horario'] ?? '');
        @endphp
        <div id="editarUsuario{{ $u->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <form action="{{ route('usuarios.actualizar', $u->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Sirve para saber que los errores vienen de este formulario --}}
                    <input type="hidden" name="formulario" value="editar_usuario{{ $u->id }}">

                    <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                        <h2 class="text-[15px] font-bold text-white">Editar usuario</h2>
                        <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    @if($edicionConError)
                        <div class="mx-6 mt-5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-3 px-6 py-5 sm:grid-cols-2">
                        <div>
                            <label class="{{ $claseLabel }}">Nombre</label>
                            <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ $valorEdicion('nombre', $u->nombre) }}" maxlength="50" required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Apellido</label>
                            <input type="text" name="apellido" class="{{ $claseInput }}" value="{{ $valorEdicion('apellido', $u->apellido) }}" maxlength="50" required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">RUT</label>
                            <input type="text" name="rut" class="{{ $claseInput }}" value="{{ $valorEdicion('rut', $u->rut) }}" maxlength="12" placeholder="12.345.678-5" data-rut required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Usuario</label>
                            <input type="text" name="usuario" class="{{ $claseInput }}" value="{{ $valorEdicion('usuario', $u->usuario) }}" maxlength="30" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Correo electrónico</label>
                            <input type="email" name="email" class="{{ $claseInput }}" value="{{ $valorEdicion('email', $u->email) }}" maxlength="100">
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Rol</label>
                            <select name="rol" class="{{ $claseInput }}" required>
                                <option value="Administrador" {{ $valorEdicion('rol', $u->rol) === 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                <option value="Usuario" {{ $valorEdicion('rol', $u->rol) === 'Usuario' ? 'selected' : '' }}>Usuario</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Estado</label>
                            <select name="estado" class="{{ $claseInput }}" required>
                                <option value="1" {{ (int)$valorEdicion('estado', $u->estado) === 1 ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ (int)$valorEdicion('estado', $u->estado) === 0 ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Establecimiento</label>
                            <select name="establecimiento_id" class="{{ $claseInput }}">
                                <option value="">Sin establecimiento</option>
                                @foreach($establecimientos as $establecimiento)
                                    <option value="{{ $establecimiento->id }}"
                                        {{ (string)$valorEdicion('establecimiento_id', $u->establecimiento_id) === (string)$establecimiento->id ? 'selected' : '' }}>
                                        {{ $establecimiento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $claseLabel }}">Profesión</label>
                            <input type="text" name="profesion" class="{{ $claseInput }}" list="profesionesAps"
                                   value="{{ $valorEdicion('profesion', $u->profesion) }}" maxlength="80" placeholder="Ej. Enfermero/a">
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Especialidad</label>
                            <input type="text" name="especialidad" class="{{ $claseInput }}"
                                   value="{{ $valorEdicion('especialidad', $u->especialidad) }}" maxlength="100" placeholder="Opcional">
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Jornada semanal (horas)</label>
                            <input type="number" name="horas_semana" class="{{ $claseInput }}" min="1" max="44" step="1"
                                   value="{{ $valorEdicion('horas_semana', $u->horas_semana) }}" placeholder="Ej. 44">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Disponibilidad semanal</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($diasSemana as $codigo => $dia)
                                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[12px] text-slate-600 transition-colors hover:bg-slate-50">
                                        <input type="checkbox" name="disponibilidad_dias[]" value="{{ $codigo }}"
                                               class="h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30"
                                               @checked(in_array($codigo, $diasEdicion, true))>
                                        {{ $dia }}
                                    </label>
                                @endforeach
                            </div>
                            <input type="text" name="disponibilidad_horario" class="{{ $claseInput }} mt-2"
                                   value="{{ $horarioEdicion }}" maxlength="60" placeholder="Horario, ej. 08:00 a 17:00">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                        <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Restablecer la contraseña: vuelve a ser el RUT del usuario --}}
        <div id="restablecerPassword{{ $u->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-md overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <form action="{{ route('usuarios.restablecer-password', $u->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                            <i class="bi bi-key"></i> Restablecer contraseña
                        </h2>
                        <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="px-6 py-5 text-[13px] text-slate-600">
                        <p>
                            La contraseña de <strong>{{ $u->nombre }} {{ $u->apellido }}</strong> volverá a ser su RUT
                            (<span class="font-mono-das">{{ $u->rut }}</span>).
                        </p>
                        <p class="mt-2 text-[12.5px] text-slate-500">
                            Úsalo cuando el usuario olvide su contraseña. Después podrá cambiarla en "Mi perfil".
                        </p>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                        <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-amber-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-amber-700">
                            <i class="bi bi-key"></i> Restablecer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="quitarTarea{{ $u->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <form action="{{ route('asignacion-horas.destroy', $u) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                        <h2 class="text-[15px] font-bold text-white">Quitar tarea de {{ $u->nombre }} {{ $u->apellido }}</h2>
                        <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="px-6 py-5">
                        <label class="{{ $claseLabel }}">Selecciona la tarea que deseas quitar</label>
                        <select name="asignacion_id" class="{{ $claseInput }}" required>
                            <option value="">Seleccionar tarea</option>
                            @foreach($u->asignacionesHoras as $asignacion)
                                <option value="{{ $asignacion->id }}">
                                    {{ $asignacion->actividad?->nombre ?? 'Sin tarea asignada' }} ({{ $asignacion->mes }}/{{ $asignacion->anio }})
                                </option>
                            @endforeach
                        </select>

                        @if($u->asignacionesHoras->isEmpty())
                            <p class="mt-3 flex items-start gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-[12.5px] text-slate-500">
                                <i class="bi bi-info-circle mt-0.5"></i> Este usuario no tiene tareas asignadas.
                            </p>
                        @else
                            <p class="mt-3 text-[12.5px] text-slate-500">
                                La tarea seleccionada se eliminará de forma permanente.
                            </p>
                        @endif
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                        <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                        <button type="submit" @disabled($u->asignacionesHoras->isEmpty())
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-rose-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50">
                            <i class="bi bi-trash3"></i> Quitar tarea
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="gestionarConsultas{{ $u->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-clipboard-check"></i>
                        Consultas de {{ $u->nombre }} {{ $u->apellido }}
                    </h2>
                    <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="space-y-4 px-6 py-5">
                    @if($u->consultas->isEmpty())
                        <p class="flex items-start gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-[12.5px] text-slate-500">
                            <i class="bi bi-info-circle mt-0.5"></i> Este usuario aún no tiene consultas asignadas.
                        </p>
                    @else
                        @foreach($u->consultas as $consulta)
                            <div class="rounded-xl border border-slate-200 p-3">
                                <form action="{{ route('consultas.actualizar', $consulta) }}" method="POST"
                                      class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_90px_90px_auto] sm:items-end">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="{{ $claseLabel }}">Consulta</label>
                                        <input type="text" name="nombre" value="{{ $consulta->nombre }}" maxlength="255" required class="{{ $claseInput }}">
                                    </div>
                                    <div>
                                        <label class="{{ $claseLabel }}">Meta</label>
                                        <input type="number" name="meta_mensual" value="{{ $consulta->meta_mensual }}" min="0" required class="{{ $claseInput }}">
                                    </div>
                                    <div>
                                        <label class="{{ $claseLabel }}">Realizadas</label>
                                        <input type="number" name="realizadas" value="{{ $consulta->realizadas }}" min="0" required class="{{ $claseInput }}">
                                    </div>
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-[12.5px] font-semibold text-white transition-colors hover:bg-indigo-700">
                                        <i class="bi bi-check2"></i> Guardar
                                    </button>
                                </form>

                                <div class="mt-2 flex flex-wrap justify-end gap-2">
                                    <form action="{{ route('consultas.aumentar', $consulta) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-[12px] font-semibold text-emerald-700 transition-colors hover:bg-emerald-100">
                                            <i class="bi bi-plus-lg"></i> +1 realizada
                                        </button>
                                    </form>
                                    <form action="{{ route('consultas.quitar', $u) }}" method="POST"
                                          onsubmit="return confirm('¿Quitar esta consulta?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="consulta_id" value="{{ $consulta->id }}">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[12px] font-semibold text-rose-600 transition-colors hover:bg-rose-600 hover:text-white">
                                            <i class="bi bi-trash3"></i> Quitar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <form action="{{ route('consultas.store') }}" method="POST"
                          class="grid gap-2 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 sm:grid-cols-[minmax(0,1fr)_90px_90px_auto] sm:items-end">
                        @csrf
                        <input type="hidden" name="usuario_id" value="{{ $u->id }}">
                        <div>
                            <label class="{{ $claseLabel }}">Nueva consulta</label>
                            <input type="text" name="nombre" maxlength="255" required class="{{ $claseInput }}"
                                   placeholder="Ej. Consultas nutricionales">
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Meta</label>
                            <input type="number" name="meta_mensual" value="0" min="0" required class="{{ $claseInput }}">
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Realizadas</label>
                            <input type="number" name="realizadas" value="0" min="0" required class="{{ $claseInput }}">
                        </div>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-[12.5px] font-semibold text-white transition-colors hover:bg-indigo-700">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                    </form>
                </div>

                <div class="flex justify-end border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cerrar</button>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Modal: crear usuario --}}
    <div id="crearUsuario" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                {{-- Sirve para saber que los errores vienen de este formulario --}}
                <input type="hidden" name="formulario" value="crear_usuario">

                <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-person-plus"></i> Crear usuario
                    </h2>
                    <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="px-6 py-5">
                    @php
                        $errorCrear = $errors->any() && old('formulario') === 'crear_usuario';
                        $mensajeCampo = fn ($campo) => $errorCrear ? $errors->first($campo) : null;
                        $diasCrear = (array) old('disponibilidad_dias', []);
                    @endphp

                    {{-- Errores del formulario, para que se vean dentro de la ventana --}}
                    @if($errorCrear)
                        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="{{ $claseLabel }}">Nombre</label>
                            <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ old('nombre') }}" maxlength="50" required>
                            @if($mensajeCampo('nombre'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('nombre') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Apellido</label>
                            <input type="text" name="apellido" class="{{ $claseInput }}" value="{{ old('apellido') }}" maxlength="50" required>
                            @if($mensajeCampo('apellido'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('apellido') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">RUT</label>
                            <input type="text" name="rut" class="{{ $claseInput }}" value="{{ old('rut') }}" maxlength="12" placeholder="12.345.678-5" data-rut required>
                            @if($mensajeCampo('rut'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('rut') }}</p>
                            @else
                                <p class="mt-1 text-[11.5px] text-slate-400">Con dígito verificador. Será la contraseña inicial.</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Usuario</label>
                            <input type="text" name="usuario" class="{{ $claseInput }}" value="{{ old('usuario') }}" maxlength="30" required>
                            @if($mensajeCampo('usuario'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('usuario') }}</p>
                            @endif
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Correo electrónico</label>
                            <input type="email" name="email" class="{{ $claseInput }}" value="{{ old('email') }}" maxlength="100" placeholder="usuario@das.cl" required>
                            @if($mensajeCampo('email'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('email') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Rol</label>
                            <select name="rol" class="{{ $claseInput }}" required>
                                <option value="">Seleccionar rol</option>
                                <option value="Administrador" @selected(old('rol') === 'Administrador')>Administrador</option>
                                <option value="Usuario" @selected(old('rol') === 'Usuario')>Usuario</option>
                            </select>
                            @if($mensajeCampo('rol'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('rol') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Establecimiento</label>
                            <select name="establecimiento_id" class="{{ $claseInput }}" required>
                                <option value="">Seleccionar establecimiento</option>
                                @foreach($establecimientos as $establecimiento)
                                    <option value="{{ $establecimiento->id }}" @selected(old('establecimiento_id') == $establecimiento->id)>{{ $establecimiento->nombre }}</option>
                                @endforeach
                            </select>
                            @if($mensajeCampo('establecimiento_id'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('establecimiento_id') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Profesión</label>
                            <input type="text" name="profesion" class="{{ $claseInput }}" list="profesionesAps"
                                   value="{{ old('profesion') }}" maxlength="80" placeholder="Ej. Enfermero/a">
                            @if($mensajeCampo('profesion'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('profesion') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Especialidad</label>
                            <input type="text" name="especialidad" class="{{ $claseInput }}"
                                   value="{{ old('especialidad') }}" maxlength="100" placeholder="Opcional">
                            @if($mensajeCampo('especialidad'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('especialidad') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Jornada semanal (horas)</label>
                            <input type="number" name="horas_semana" class="{{ $claseInput }}" min="1" max="44" step="1"
                                   value="{{ old('horas_semana') }}" placeholder="Ej. 44">
                            @if($mensajeCampo('horas_semana'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('horas_semana') }}</p>
                            @endif
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Disponibilidad semanal</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($diasSemana as $codigo => $dia)
                                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[12px] text-slate-600 transition-colors hover:bg-slate-50">
                                        <input type="checkbox" name="disponibilidad_dias[]" value="{{ $codigo }}"
                                               class="h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30"
                                               @checked(in_array($codigo, $diasCrear, true))>
                                        {{ $dia }}
                                    </label>
                                @endforeach
                            </div>
                            <input type="text" name="disponibilidad_horario" class="{{ $claseInput }} mt-2"
                                   value="{{ old('disponibilidad_horario') }}" maxlength="60" placeholder="Horario, ej. 08:00 a 17:00">
                            @if($mensajeCampo('disponibilidad_horario'))
                                <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('disponibilidad_horario') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                        <i class="bi bi-plus-lg"></i> Crear usuario
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: importar catálogo desde CSV o XLSX --}}
    <div id="importarCatalogo" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('usuarios.importar') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-upload"></i> Importar catálogo
                    </h2>
                    <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="space-y-4 px-6 py-5">
                    @if(session('import_errores'))
                        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[12.5px] text-rose-700">
                            <p class="font-semibold">
                                {{ session('import_total', count(session('import_errores'))) }}
                                {{ (int) session('import_total', count(session('import_errores'))) === 1 ? 'fila con errores' : 'filas con errores' }}.
                                No se guardó ningún cambio.
                            </p>
                            <ul class="mt-1 max-h-40 list-disc space-y-1 overflow-y-auto pl-4 font-mono text-[11.5px]">
                                @foreach(session('import_errores') as $errorImportacion)
                                    <li>{{ $errorImportacion }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="{{ $claseLabel }}">Archivo</label>
                        <input type="file" name="archivo" accept=".csv,.txt,.xlsx" required
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="mt-1 text-[11.5px] text-slate-400">
                            Hasta 4 MB y 2000 filas. La importación es todo o nada: si una fila falla, no se guarda ninguna.
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-[12px] text-slate-600">
                        <p class="font-bold text-slate-700">Columnas del archivo</p>
                        <p class="mt-1">
                            Obligatorias: <span class="font-mono">rut</span>, <span class="font-mono">nombre</span>,
                            <span class="font-mono">apellido</span>, <span class="font-mono">usuario</span>,
                            <span class="font-mono">email</span>, <span class="font-mono">rol</span>.
                        </p>
                        <p class="mt-1">
                            Opcionales: <span class="font-mono">estado</span>, <span class="font-mono">profesion</span>,
                            <span class="font-mono">especialidad</span>, <span class="font-mono">horas_semana</span>,
                            <span class="font-mono">disponibilidad</span> (ej. <span class="font-mono">lun,mar,mie</span>),
                            <span class="font-mono">horario</span>, <span class="font-mono">establecimiento</span>
                            (nombre o código; no aplica a Administrador).
                        </p>
                        <p class="mt-2 text-[11.5px] text-slate-500">
                            Descarga el catálogo con "Exportar catálogo" para usar ese mismo archivo como plantilla.
                            Si el RUT ya existe, el usuario se actualiza; la contraseña no se modifica.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                        <i class="bi bi-upload"></i> Importar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@include('partials.rut-formato')
@endsection

@push('scripts')
<script>
    // Si al crear un usuario hubo errores, se vuelve a abrir el formulario con los datos escritos
    @if($errors->any() && old('formulario') === 'crear_usuario')
        abrirModal('crearUsuario');
    @endif

    // Igual al editar: se reabre la ventana del usuario afectado y se muestran los errores
    @if($errors->any() && str_starts_with((string) old('formulario'), 'editar_usuario'))
        abrirModal('editarUsuario' + @json(substr((string) old('formulario'), strlen('editar_usuario'))));
    @endif

    // Si la importación del catálogo falló, se reabre la ventana con el detalle
    @if(session('import_errores'))
        abrirModal('importarCatalogo');
    @endif
</script>
@endpush
