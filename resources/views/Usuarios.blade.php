@extends('layouts.app')

@php
    $esAdmin = Auth::user()?->rol === 'Administrador';
    $usuarios = $usuarios ?? collect();
    $establecimientos = $establecimientos ?? collect();

    $claseInput = 'h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[13px] text-slate-700 outline-none transition-colors focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBadge = 'inline-flex items-center rounded-md border px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide';
    $claseBotonSecundario = 'inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-[12.5px] font-semibold text-slate-600 transition-colors hover:bg-slate-50';
@endphp

@section('title', 'Gestión de usuarios')
@section('section_number', '02')
@section('section_name', 'Administración')
@section('subtitle', 'Administra usuarios, establecimientos y consultas asignadas.')

@section('actions')
    @if($esAdmin)
        <button type="button" data-modal-open="crearUsuario"
                class="inline-flex h-9 items-center gap-2 rounded-lg bg-indigo-600 px-3.5 text-[12.5px] font-semibold text-white transition-colors hover:bg-indigo-700">
            <i class="bi bi-person-plus"></i> Nuevo usuario
        </button>
    @endif
@endsection

@section('content')
<div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
        <div>
            <h2 class="flex items-center gap-2 text-[14.5px] font-bold text-slate-900">
                <i class="bi bi-people text-indigo-500"></i>
                Usuarios registrados
            </h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">
                {{ $usuarios->count() }} {{ $usuarios->count() === 1 ? 'usuario registrado' : 'usuarios registrados' }}
            </p>
        </div>
    </div>

    <div class="overflow-x-auto px-5 pb-5 pt-3">
        <table class="w-full min-w-[900px] border-collapse">
            <thead>
                <tr class="bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="whitespace-nowrap px-3 py-2.5 text-left">Usuario</th>
                    <th class="whitespace-nowrap px-3 py-2.5 text-left">RUT</th>
                    <th class="whitespace-nowrap px-3 py-2.5 text-left">Cuenta</th>
                    <th class="whitespace-nowrap px-3 py-2.5 text-left">Rol</th>
                    <th class="whitespace-nowrap px-3 py-2.5 text-left">Establecimiento</th>
                    <th class="min-w-[240px] px-3 py-2.5 text-left">Asignaciones</th>
                    <th class="whitespace-nowrap px-3 py-2.5 text-left">Estado</th>
                    @if($esAdmin)
                        <th class="whitespace-nowrap px-3 py-2.5 text-center">Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody class="text-[13px] text-slate-700">
                @forelse($usuarios as $u)
                    <tr class="border-b border-slate-100 transition-colors last:border-0 hover:bg-slate-50">
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-2.5">
                                @if($u->foto_perfil)
                                    <img src="{{ asset('storage/' . $u->foto_perfil) }}" class="h-9 w-9 rounded-full object-cover" alt="Foto de {{ $u->nombre }}">
                                @else
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-[16px] text-slate-400">
                                        <i class="bi bi-person"></i>
                                    </span>
                                @endif
                                <span class="font-semibold text-slate-800">{{ $u->nombre }} {{ $u->apellido }}</span>
                            </div>
                        </td>

                        <td class="font-mono-das px-3 py-3">{{ $u->rut }}</td>
                        <td class="px-3 py-3">{{ $u->usuario }}</td>

                        <td class="px-3 py-3">
                            <span class="{{ $claseBadge }} {{ $u->rol === 'Administrador' ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                {{ $u->rol }}
                            </span>
                        </td>

                        <td class="px-3 py-3">{{ $u->establecimientoAsignado?->nombre ?? $u->establecimiento ?? 'Sin establecimiento' }}</td>

                        <td class="px-3 py-3">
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

                        <td class="px-3 py-3">
                            @if((int)$u->estado === 1)
                                <span class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-emerald-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Activo
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-rose-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Inactivo
                                </span>
                            @endif
                        </td>

                        @if($esAdmin)
                            <td class="px-3 py-3">
                                <div class="flex flex-wrap justify-center gap-1.5">
                                    <button type="button" data-modal-open="editarUsuario{{ $u->id }}"
                                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 text-[12px] font-semibold text-indigo-700 transition-colors hover:bg-indigo-100">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button type="button" data-modal-open="quitarTarea{{ $u->id }}"
                                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 text-[12px] font-semibold text-rose-700 transition-colors hover:bg-rose-100">
                                        <i class="bi bi-trash3"></i> Quitar tarea
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $esAdmin ? 8 : 7 }}" class="px-3 py-8 text-center text-[13px] text-slate-500">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($esAdmin)
    @foreach($usuarios as $u)
        <div id="editarUsuario{{ $u->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <form action="{{ route('usuarios.actualizar', $u->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                        <h2 class="text-[15px] font-bold text-slate-900">Editar usuario</h2>
                        <button type="button" data-modal-close class="text-slate-400 transition-colors hover:text-slate-600" aria-label="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="grid gap-3 px-6 py-5 sm:grid-cols-2">
                        <div>
                            <label class="{{ $claseLabel }}">Nombre</label>
                            <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ $u->nombre }}" maxlength="50" required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Apellido</label>
                            <input type="text" name="apellido" class="{{ $claseInput }}" value="{{ $u->apellido }}" maxlength="50" required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">RUT</label>
                            <input type="text" name="rut" class="{{ $claseInput }}" value="{{ $u->rut }}" maxlength="12" placeholder="12.345.678-9" data-rut required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Usuario</label>
                            <input type="text" name="usuario" class="{{ $claseInput }}" value="{{ $u->usuario }}" maxlength="30" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Correo electrónico</label>
                            <input type="email" name="email" class="{{ $claseInput }}" value="{{ $u->email }}" maxlength="100">
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Rol</label>
                            <select name="rol" class="{{ $claseInput }}" required>
                                <option value="Administrador" {{ $u->rol === 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                <option value="Usuario" {{ $u->rol === 'Usuario' ? 'selected' : '' }}>Usuario</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Estado</label>
                            <select name="estado" class="{{ $claseInput }}" required>
                                <option value="1" {{ (int)$u->estado === 1 ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ (int)$u->estado === 0 ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Establecimiento</label>
                            <select name="establecimiento_id" class="{{ $claseInput }}">
                                <option value="">Sin establecimiento</option>
                                @foreach($establecimientos as $establecimiento)
                                    <option value="{{ $establecimiento->id }}"
                                        {{ (string)$u->establecimiento_id === (string)$establecimiento->id ? 'selected' : '' }}>
                                        {{ $establecimiento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                        <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                        <button type="submit"
                                class="inline-flex h-9 items-center justify-center rounded-lg bg-indigo-600 px-4 text-[12.5px] font-semibold text-white transition-colors hover:bg-indigo-700">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="quitarTarea{{ $u->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
             class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
            <div class="das-modal-card max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <form action="{{ route('asignacion-horas.destroy', $u->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                        <h2 class="text-[15px] font-bold text-slate-900">Quitar tarea de {{ $u->nombre }} {{ $u->apellido }}</h2>
                        <button type="button" data-modal-close class="text-slate-400 transition-colors hover:text-slate-600" aria-label="Cerrar">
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
                                class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-rose-600 px-4 text-[12.5px] font-semibold text-white transition-colors hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50">
                            <i class="bi bi-trash3"></i> Quitar tarea
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    {{-- Modal: crear usuario --}}
    <div id="crearUsuario" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                {{-- Sirve para saber que los errores vienen de este formulario --}}
                <input type="hidden" name="formulario" value="crear_usuario">

                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                        <i class="bi bi-person-plus text-indigo-500"></i> Crear usuario
                    </h2>
                    <button type="button" data-modal-close class="text-slate-400 transition-colors hover:text-slate-600" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="px-6 py-5">
                    {{-- Errores del formulario, para que se vean dentro de la ventana --}}
                    @if($errors->any() && old('formulario') === 'crear_usuario')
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
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Apellido</label>
                            <input type="text" name="apellido" class="{{ $claseInput }}" value="{{ old('apellido') }}" maxlength="50" required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">RUT</label>
                            <input type="text" name="rut" class="{{ $claseInput }}" value="{{ old('rut') }}" maxlength="12" placeholder="12.345.678-9" data-rut required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Usuario</label>
                            <input type="text" name="usuario" class="{{ $claseInput }}" value="{{ old('usuario') }}" maxlength="30" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="{{ $claseLabel }}">Correo electrónico</label>
                            <input type="email" name="email" class="{{ $claseInput }}" value="{{ old('email') }}" maxlength="100" placeholder="usuario@das.cl" required>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Rol</label>
                            <select name="rol" class="{{ $claseInput }}" required>
                                <option value="">Seleccionar rol</option>
                                <option value="Administrador" @selected(old('rol') === 'Administrador')>Administrador</option>
                                <option value="Usuario" @selected(old('rol') === 'Usuario')>Usuario</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $claseLabel }}">Establecimiento</label>
                            <select name="establecimiento_id" class="{{ $claseInput }}" required>
                                <option value="">Seleccionar establecimiento</option>
                                @foreach($establecimientos as $establecimiento)
                                    <option value="{{ $establecimiento->id }}" @selected(old('establecimiento_id') == $establecimiento->id)>{{ $establecimiento->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                    <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                    <button type="submit"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 text-[12.5px] font-semibold text-white transition-colors hover:bg-indigo-700">
                        <i class="bi bi-plus-lg"></i> Crear usuario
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
</script>
@endpush
