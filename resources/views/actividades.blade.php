@extends('layouts.app')

@php
    $actividades = $actividades ?? collect();
    $tipos = $tipos ?? collect();
    $establecimientos = $establecimientos ?? collect();

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBadge = 'inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase';
    $claseBotonSecundario = 'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50';

    $totalActivas = $actividades->where('activo', true)->count();
    $totalAsignaciones = $actividades->sum('asignaciones_count');
@endphp

@section('title', 'Actividades')
@section('section_number', '02')
@section('section_name', 'Administración')
@section('subtitle', 'Catálogo de actividades asistenciales: tipo, código y establecimiento donde se ofrecen.')

@section('actions')
    <a href="{{ route('establecimientos') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-building"></i> Ver establecimientos
    </a>
    <button type="button" data-modal-open="crearActividad"
            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
        <i class="bi bi-plus-circle"></i> Nueva actividad
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Actividades</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $actividades->count() }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Registradas en el catálogo</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Activas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-emerald-600">{{ $totalActivas }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Disponibles para programar</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Tipos</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $tipos->count() }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Consulta, preventiva, taller y otros</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Asignaciones</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $totalAsignaciones }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Tareas vinculadas a estas actividades</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-list-check text-indigo-500"></i>
                    Catálogo de actividades
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    {{ $actividades->count() }} {{ $actividades->count() === 1 ? 'actividad registrada' : 'actividades registradas' }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="whitespace-nowrap px-6 py-3 text-left">Actividad</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Tipo</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Código</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Establecimiento</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Asignaciones</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                        <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @if($actividades->isEmpty())
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                                        <i class="bi bi-list-check"></i>
                                    </span>
                                    <p class="mt-3 text-[15px] font-bold text-slate-600">Sin actividades</p>
                                    <p class="text-[13px] text-slate-500">Aún no hay actividades en el catálogo.</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach($actividades as $actividad)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <span class="block font-semibold text-slate-800">{{ $actividad->nombre }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($actividad->tipoActividad)
                                        <span class="{{ $claseBadge }} border-indigo-200 bg-indigo-50 text-indigo-700">{{ $actividad->tipoActividad->nombre }}</span>
                                    @else
                                        <span class="text-[12.5px] text-slate-400">Sin tipo</span>
                                    @endif
                                </td>
                                <td class="font-mono-das px-6 py-4">{{ $actividad->codigo }}</td>
                                <td class="px-6 py-4">
                                    {{ $actividad->establecimiento?->nombre ?? 'Todos los establecimientos' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono-das rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11.5px] font-semibold text-slate-600">{{ $actividad->asignaciones_count }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($actividad->activo)
                                        <span class="{{ $claseBadge }} border-emerald-200 bg-emerald-50 text-emerald-700">Activa</span>
                                    @else
                                        <span class="{{ $claseBadge }} border-rose-200 bg-rose-50 text-rose-700">Inactiva</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <button type="button" data-modal-open="editarActividad{{ $actividad->id }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                            <i class="bi bi-pencil"></i> Editar
                                        </button>
                                        <form action="{{ route('actividades.estado', $actividad->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-[12px] font-semibold transition-colors {{ $actividad->activo ? 'border-amber-300 bg-white text-amber-700 hover:bg-amber-50' : 'border-emerald-300 bg-white text-emerald-700 hover:bg-emerald-50' }}">
                                                <i class="bi {{ $actividad->activo ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                                {{ $actividad->activo ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal: crear actividad --}}
<div id="crearActividad" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('actividades.store') }}" method="POST">
            @csrf
            <input type="hidden" name="formulario" value="crear_actividad">

            <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                    <i class="bi bi-plus-circle"></i> Nueva actividad
                </h2>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="px-6 py-5">
                @php
                    $errorCrear = $errors->any() && old('formulario') === 'crear_actividad';
                    $mensajeCampo = fn ($campo) => $errorCrear ? $errors->first($campo) : null;
                @endphp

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
                    <div class="sm:col-span-2">
                        <label class="{{ $claseLabel }}">Nombre</label>
                        <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ old('nombre') }}" maxlength="120" required placeholder="Ej. Consulta de enfermería">
                        @if($mensajeCampo('nombre'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('nombre') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Tipo</label>
                        <select name="tipo_actividad_id" class="{{ $claseInput }}" required>
                            <option value="">Seleccionar tipo</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" @selected((string) old('tipo_actividad_id') === (string) $tipo->id)>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @if($mensajeCampo('tipo_actividad_id'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('tipo_actividad_id') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Código</label>
                        <input type="text" name="codigo" class="{{ $claseInput }}" value="{{ old('codigo') }}" maxlength="30" required placeholder="Ej. CONS-ENF">
                        @if($mensajeCampo('codigo'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('codigo') }}</p>
                        @endif
                    </div>
                    <div class="sm:col-span-2">
                        <label class="{{ $claseLabel }}">Establecimiento</label>
                        <select name="establecimiento_id" class="{{ $claseInput }}">
                            <option value="">Todos los establecimientos</option>
                            @foreach($establecimientos as $establecimiento)
                                <option value="{{ $establecimiento->id }}" @selected((string) old('establecimiento_id') === (string) $establecimiento->id)>{{ $establecimiento->nombre }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[11.5px] text-slate-500">Déjalo en «Todos» si la actividad se ofrece en toda la red.</p>
                        @if($mensajeCampo('establecimiento_id'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('establecimiento_id') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Estado</label>
                        <select name="activo" class="{{ $claseInput }}">
                            <option value="1" @selected(old('activo', '1') === '1')>Activa</option>
                            <option value="0" @selected(old('activo') === '0')>Inactiva</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                    <i class="bi bi-plus-lg"></i> Crear actividad
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modales: editar actividad --}}
@foreach($actividades as $actividad)
    @php
        $edicionConError = $errors->any() && old('formulario') === 'editar_actividad'.$actividad->id;
        $valorEdicion = fn ($campo, $actual) => $edicionConError ? old($campo, $actual) : $actual;
    @endphp

    <div id="editarActividad{{ $actividad->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('actividades.actualizar', $actividad->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="formulario" value="editar_actividad{{ $actividad->id }}">

                <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                    <h2 class="text-[15px] font-bold text-white">Editar actividad</h2>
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
                    <div class="sm:col-span-2">
                        <label class="{{ $claseLabel }}">Nombre</label>
                        <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ $valorEdicion('nombre', $actividad->nombre) }}" maxlength="120" required>
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Tipo</label>
                        <select name="tipo_actividad_id" class="{{ $claseInput }}" required>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}"
                                    {{ (string) $valorEdicion('tipo_actividad_id', $actividad->tipo_actividad_id) === (string) $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Código</label>
                        <input type="text" name="codigo" class="{{ $claseInput }}" value="{{ $valorEdicion('codigo', $actividad->codigo) }}" maxlength="30" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="{{ $claseLabel }}">Establecimiento</label>
                        <select name="establecimiento_id" class="{{ $claseInput }}">
                            <option value="" {{ $valorEdicion('establecimiento_id', $actividad->establecimiento_id) === null || $valorEdicion('establecimiento_id', $actividad->establecimiento_id) === '' ? 'selected' : '' }}>Todos los establecimientos</option>
                            @foreach($establecimientos as $establecimiento)
                                <option value="{{ $establecimiento->id }}"
                                    {{ (string) $valorEdicion('establecimiento_id', $actividad->establecimiento_id) === (string) $establecimiento->id ? 'selected' : '' }}>
                                    {{ $establecimiento->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Estado</label>
                        <select name="activo" class="{{ $claseInput }}" required>
                            <option value="1" {{ (int) $valorEdicion('activo', $actividad->activo) === 1 ? 'selected' : '' }}>Activa</option>
                            <option value="0" {{ (int) $valorEdicion('activo', $actividad->activo) === 0 ? 'selected' : '' }}>Inactiva</option>
                        </select>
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
@endforeach
@endsection

@push('scripts')
<script>
    @if($errors->any() && old('formulario') === 'crear_actividad')
        abrirModal('crearActividad');
    @endif

    @if($errors->any() && str_starts_with((string) old('formulario'), 'editar_actividad'))
        abrirModal('editarActividad' + @json(substr((string) old('formulario'), strlen('editar_actividad'))));
    @endif
</script>
@endpush
