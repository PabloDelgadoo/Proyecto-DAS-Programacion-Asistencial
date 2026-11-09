@extends('layouts.app')

@php
    $establecimientos = $establecimientos ?? collect();
    $tipos = $tipos ?? collect();

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBadge = 'inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase';
    $claseBotonSecundario = 'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50';

    $totalActivos = $establecimientos->where('activo', true)->count();
    $totalProfesionales = $establecimientos->sum('usuarios_count');
@endphp

@section('title', 'Establecimientos')
@section('section_number', '02')
@section('section_name', 'Administración')
@section('subtitle', 'Catálogo de la red APS: tipo, código y ubicación de cada establecimiento.')

@section('actions')
    <a href="{{ route('usuarios') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-people"></i> Gestionar usuarios
    </a>
    <button type="button" data-modal-open="crearEstablecimiento"
            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
        <i class="bi bi-plus-circle"></i> Nuevo establecimiento
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Establecimientos</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $establecimientos->count() }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Registrados en el catálogo</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Activos</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-emerald-600">{{ $totalActivos }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Disponibles para asignar</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Tipos</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $tipos->count() }}</span>
            <p class="mt-3 text-[12px] text-slate-500">CESFAM, CECOSF, SAR y otros</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Profesionales</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $totalProfesionales }}</span>
            <p class="mt-3 text-[12px] text-slate-500">Asignados a un establecimiento</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-building text-indigo-500"></i>
                    Catálogo de establecimientos
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    {{ $establecimientos->count() }} {{ $establecimientos->count() === 1 ? 'establecimiento registrado' : 'establecimientos registrados' }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="whitespace-nowrap px-6 py-3 text-left">Establecimiento</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Tipo</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Código</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Comuna</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Dirección</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Profesionales</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                        <th class="whitespace-nowrap px-6 py-3 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @if($establecimientos->isEmpty())
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                                        <i class="bi bi-building"></i>
                                    </span>
                                    <p class="mt-3 text-[15px] font-bold text-slate-600">Sin establecimientos</p>
                                    <p class="text-[13px] text-slate-500">Aún no hay recintos en el catálogo.</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach($establecimientos as $establecimiento)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <span class="block font-semibold text-slate-800">{{ $establecimiento->nombre }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($establecimiento->tipoEstablecimiento)
                                        <span class="{{ $claseBadge }} border-indigo-200 bg-indigo-50 text-indigo-700">{{ $establecimiento->tipoEstablecimiento->nombre }}</span>
                                    @else
                                        <span class="text-[12.5px] text-slate-400">Sin tipo</span>
                                    @endif
                                </td>
                                <td class="font-mono-das px-6 py-4">{{ $establecimiento->codigo ?? '—' }}</td>
                                <td class="px-6 py-4">{{ $establecimiento->comuna ?? '—' }}</td>
                                <td class="px-6 py-4">{{ $establecimiento->direccion ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-mono-das rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11.5px] font-semibold text-slate-600">{{ $establecimiento->usuarios_count }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($establecimiento->activo)
                                        <span class="{{ $claseBadge }} border-emerald-200 bg-emerald-50 text-emerald-700">Activo</span>
                                    @else
                                        <span class="{{ $claseBadge }} border-rose-200 bg-rose-50 text-rose-700">Inactivo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center">
                                        <button type="button" data-modal-open="editarEstablecimiento{{ $establecimiento->id }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                            <i class="bi bi-pencil"></i> Editar
                                        </button>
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

{{-- Modal: crear establecimiento --}}
<div id="crearEstablecimiento" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('establecimientos.store') }}" method="POST">
            @csrf
            <input type="hidden" name="formulario" value="crear_establecimiento">

            <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                    <i class="bi bi-plus-circle"></i> Nuevo establecimiento
                </h2>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="px-6 py-5">
                @php
                    $errorCrear = $errors->any() && old('formulario') === 'crear_establecimiento';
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
                        <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ old('nombre') }}" maxlength="100" required placeholder="Ej. CESFAM Los Cerros">
                        @if($mensajeCampo('nombre'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('nombre') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Tipo</label>
                        <select name="tipo_establecimiento_id" class="{{ $claseInput }}" required>
                            <option value="">Seleccionar tipo</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" @selected((string) old('tipo_establecimiento_id') === (string) $tipo->id)>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @if($mensajeCampo('tipo_establecimiento_id'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('tipo_establecimiento_id') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Código</label>
                        <input type="text" name="codigo" class="{{ $claseInput }}" value="{{ old('codigo') }}" maxlength="30" placeholder="Opcional">
                        @if($mensajeCampo('codigo'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('codigo') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Comuna</label>
                        <input type="text" name="comuna" class="{{ $claseInput }}" value="{{ old('comuna') }}" maxlength="80" placeholder="Ej. Talcahuano">
                        @if($mensajeCampo('comuna'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('comuna') }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Estado</label>
                        <select name="activo" class="{{ $claseInput }}">
                            <option value="1" @selected(old('activo', '1') === '1')>Activo</option>
                            <option value="0" @selected(old('activo') === '0')>Inactivo</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="{{ $claseLabel }}">Dirección</label>
                        <input type="text" name="direccion" class="{{ $claseInput }}" value="{{ old('direccion') }}" maxlength="120" placeholder="Opcional">
                        @if($mensajeCampo('direccion'))
                            <p class="mt-1 text-[11.5px] font-medium text-rose-600">{{ $mensajeCampo('direccion') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                    <i class="bi bi-plus-lg"></i> Crear establecimiento
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modales: editar establecimiento --}}
@foreach($establecimientos as $establecimiento)
    @php
        $edicionConError = $errors->any() && old('formulario') === 'editar_establecimiento'.$establecimiento->id;
        $valorEdicion = fn ($campo, $actual) => $edicionConError ? old($campo, $actual) : $actual;
    @endphp

    <div id="editarEstablecimiento{{ $establecimiento->id }}" data-modal data-modal-backdrop role="dialog" aria-modal="true" aria-hidden="true"
         class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
        <div class="das-modal-card max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <form action="{{ route('establecimientos.actualizar', $establecimiento->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="formulario" value="editar_establecimiento{{ $establecimiento->id }}">

                <div class="flex items-center justify-between bg-slate-800 px-6 py-4">
                    <h2 class="text-[15px] font-bold text-white">Editar establecimiento</h2>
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
                        <input type="text" name="nombre" class="{{ $claseInput }}" value="{{ $valorEdicion('nombre', $establecimiento->nombre) }}" maxlength="100" required>
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Tipo</label>
                        <select name="tipo_establecimiento_id" class="{{ $claseInput }}" required>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}"
                                    {{ (string) $valorEdicion('tipo_establecimiento_id', $establecimiento->tipo_establecimiento_id) === (string) $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Código</label>
                        <input type="text" name="codigo" class="{{ $claseInput }}" value="{{ $valorEdicion('codigo', $establecimiento->codigo) }}" maxlength="30">
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Comuna</label>
                        <input type="text" name="comuna" class="{{ $claseInput }}" value="{{ $valorEdicion('comuna', $establecimiento->comuna) }}" maxlength="80">
                    </div>
                    <div>
                        <label class="{{ $claseLabel }}">Estado</label>
                        <select name="activo" class="{{ $claseInput }}" required>
                            <option value="1" {{ (int) $valorEdicion('activo', $establecimiento->activo) === 1 ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ (int) $valorEdicion('activo', $establecimiento->activo) === 0 ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="{{ $claseLabel }}">Dirección</label>
                        <input type="text" name="direccion" class="{{ $claseInput }}" value="{{ $valorEdicion('direccion', $establecimiento->direccion) }}" maxlength="120">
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
    @if($errors->any() && old('formulario') === 'crear_establecimiento')
        abrirModal('crearEstablecimiento');
    @endif

    @if($errors->any() && str_starts_with((string) old('formulario'), 'editar_establecimiento'))
        abrirModal('editarEstablecimiento' + @json(substr((string) old('formulario'), strlen('editar_establecimiento'))));
    @endif
</script>
@endpush
