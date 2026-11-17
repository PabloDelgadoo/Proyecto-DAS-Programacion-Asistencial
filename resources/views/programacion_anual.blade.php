@extends('layouts.app')

@php
    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';
    $claseBotonSecundario = 'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50';
    $claseBadge = 'inline-flex shrink-0 items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase';

    $conProgramacion = $filas->filter(fn ($fila) => (float) $fila->programadas > 0)->count();
    $totalProgramadas = $filas->sum('programadas');
    $totalEjecutadas = $filas->sum('ejecutadas');
    $brechaAnual = $totalProgramadas - $totalEjecutadas;

    $filtrosExportacion = array_filter([
        'establecimiento_id' => $establecimientoId,
        'anio' => $anio,
    ], fn ($valor) => $valor !== null && $valor !== '');
@endphp

@section('title', 'Programación Anual')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Horas comprometidas por profesional y mes durante el año.')

@section('actions')
    <a href="{{ route('dashboard', array_filter(['establecimiento_id' => $establecimientoId, 'anio' => $anio])) }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-arrow-left"></i> Volver al dashboard
    </a>

    <a href="{{ route('dashboard.exportar.excel', $filtrosExportacion) }}"
       class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-emerald-700">
        <i class="bi bi-file-earmark-excel"></i> Exportar Excel
    </a>

    <button type="button" data-modal-open="cargarAnual"
            class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
        <i class="bi bi-calendar-plus"></i> Cargar programación anual
    </button>
@endsection

@section('content')
<div class="space-y-4">
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-[13px] font-medium text-rose-700">
            <p class="font-bold">No se pudo guardar la programación:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Profesionales con programación</p>
            <div class="mt-2 flex items-baseline gap-1.5">
                <span class="font-mono-das text-[28px] font-black leading-none text-slate-900">{{ $conProgramacion }}</span>
                <span class="text-[12px] text-slate-500">de {{ $filas->count() }}</span>
            </div>
            <p class="mt-3 text-[12px] text-slate-500">Año {{ $anio }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas programadas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ number_format($totalProgramadas, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">Comprometidas en los 12 meses</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas ejecutadas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-emerald-600">
                {{ number_format($totalEjecutadas, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">Registradas en el año</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Brecha anual</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $brechaAnual > 0 ? 'text-rose-600' : 'text-slate-900' }}">
                {{ $brechaAnual > 0 ? '+' : '' }}{{ number_format($brechaAnual, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">Programadas − ejecutadas</p>
        </div>
    </div>

    <form method="GET" action="{{ route('programacion-anual.index') }}"
          class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_auto] lg:items-end">
            <div>
                <label for="establecimiento_id" class="{{ $claseLabel }}">Establecimiento</label>
                <select name="establecimiento_id" id="establecimiento_id" class="{{ $claseInput }}">
                    <option value="">Todos los establecimientos</option>
                    @foreach ($establecimientos as $establecimiento)
                        <option value="{{ $establecimiento->id }}" @selected((string) $establecimientoId === (string) $establecimiento->id)>
                            {{ $establecimiento->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="anio" class="{{ $claseLabel }}">Año</label>
                <select name="anio" id="anio" class="{{ $claseInput }}">
                    @foreach ($anios as $opcion)
                        <option value="{{ $opcion }}" @selected((int) $opcion === $anio)>{{ $opcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-slate-800 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-slate-900">
                    <i class="bi bi-funnel"></i> Aplicar filtros
                </button>
                <a href="{{ route('programacion-anual.index') }}"
                   class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    Limpiar
                </a>
            </div>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-[15px] font-bold text-slate-900">Matriz de programación {{ $anio }}</h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Horas programadas por mes para cada profesional. Las horas ejecutadas se registran en Asignación de tareas.
                </p>
            </div>

            <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                {{ $filas->count() }} {{ $filas->count() === 1 ? 'profesional' : 'profesionales' }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1500px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="sticky left-0 z-10 whitespace-nowrap bg-slate-50 px-5 py-3 text-left">Profesional</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Establecimiento</th>
                        @foreach ($meses as $nombreMes)
                            <th class="whitespace-nowrap px-2 py-3 text-center">{{ $nombreMes }}</th>
                        @endforeach
                        <th class="whitespace-nowrap px-4 py-3 text-right">Total</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right">Ejecutadas</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right">Brecha</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Cumplimiento</th>
                        <th class="whitespace-nowrap px-5 py-3 text-left">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[12.5px] text-slate-700">
                    @forelse ($filas as $fila)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="sticky left-0 z-10 bg-white px-5 py-3">
                                <span class="block font-semibold text-slate-800">
                                    {{ trim($fila->usuario->nombre . ' ' . $fila->usuario->apellido) }}
                                </span>
                                <span class="text-[11.5px] text-slate-500">{{ $fila->usuario->profesion ?? 'Sin profesión registrada' }}</span>
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $fila->establecimiento?->nombre ?? 'Sin establecimiento' }}
                            </td>

                            @foreach ($meses as $numeroMes => $nombreMes)
                                @php($programadasMes = (float) ($fila->programadas_mes[$numeroMes] ?? 0))
                                <td class="font-mono-das px-2 py-3 text-center {{ $programadasMes > 0 ? 'font-semibold text-slate-800' : 'text-slate-300' }}"
                                    title="{{ $nombreMes }}: {{ number_format((float) ($fila->ejecutadas_mes[$numeroMes] ?? 0), 1, ',', '.') }} h ejecutadas">
                                    {{ $programadasMes > 0 ? number_format($programadasMes, 0, ',', '.') : '—' }}
                                </td>
                            @endforeach

                            <td class="font-mono-das px-4 py-3 text-right font-semibold text-slate-900">
                                {{ $fila->programadas > 0 ? number_format($fila->programadas, 1, ',', '.') . ' h' : '—' }}
                            </td>

                            <td class="font-mono-das px-4 py-3 text-right text-slate-600">
                                {{ $fila->programadas > 0 ? number_format($fila->ejecutadas, 1, ',', '.') . ' h' : '—' }}
                            </td>

                            <td class="font-mono-das px-4 py-3 text-right {{ $fila->programadas > 0 && $fila->brecha > 0 ? 'font-semibold text-rose-600' : 'text-slate-600' }}">
                                {{ $fila->programadas > 0 ? number_format($fila->brecha, 1, ',', '.') . ' h' : '—' }}
                            </td>

                            <td class="px-4 py-3">
                                @if ($fila->programadas > 0)
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full {{ $fila->porcentaje < $umbralAmarillo ? 'bg-rose-500' : ($fila->porcentaje < $umbralVerde ? 'bg-amber-400' : 'bg-emerald-500') }}"
                                                 style="width: {{ min(100, max(0, $fila->porcentaje)) }}%;"></div>
                                        </div>
                                        <span class="font-mono-das text-[11.5px] font-semibold text-slate-600">
                                            {{ number_format($fila->porcentaje, 1, ',', '.') }}%
                                        </span>
                                    </div>
                                @else
                                    <span class="text-[12px] text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="px-5 py-3">
                                <span class="{{ $claseBadge }} {{ $fila->clase_estado }}">{{ $fila->estado }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="20" class="px-6 py-10 text-center text-[13px] text-slate-500">
                                No hay profesionales para los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="cargarAnual" data-modal data-modal-backdrop aria-hidden="true"
     class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm">
    <div class="das-modal-card w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <form action="{{ route('programacion-anual.guardar') }}" method="POST">
            @csrf

            <div class="flex items-start justify-between gap-3 bg-slate-800 px-6 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-white">
                        <i class="bi bi-calendar-plus"></i> Cargar programación anual
                    </h2>
                    <p class="mt-0.5 text-[12.5px] text-slate-300">
                        Define las horas comprometidas de cada mes para un profesional y una actividad.
                    </p>
                </div>
                <button type="button" data-modal-close class="text-slate-300 transition-colors hover:text-white" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="px-6 py-5">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="anual_usuario_id" class="{{ $claseLabel }}">Profesional</label>
                        <select name="usuario_id" id="anual_usuario_id" class="{{ $claseInput }}" required>
                            <option value="">Selecciona un profesional</option>
                            @foreach ($filas as $fila)
                                <option value="{{ $fila->usuario->id }}" @selected((int) old('usuario_id') === (int) $fila->usuario->id)>
                                    {{ trim($fila->usuario->nombre . ' ' . $fila->usuario->apellido) }}
                                    — {{ $fila->establecimiento?->nombre ?? 'Sin establecimiento' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="anual_actividad_id" class="{{ $claseLabel }}">Actividad</label>
                        <select name="actividad_id" id="anual_actividad_id" class="{{ $claseInput }}" required>
                            <option value="">Selecciona una actividad</option>
                            @foreach ($tiposActividad as $tipo)
                                <optgroup label="{{ $tipo->nombre }}">
                                    @foreach ($tipo->actividades as $actividad)
                                        <option value="{{ $actividad->id }}" @selected((int) old('actividad_id') === (int) $actividad->id)>
                                            {{ $actividad->nombre }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="anual_anio" class="{{ $claseLabel }}">Año</label>
                    <input type="number" name="anio" id="anual_anio" class="{{ $claseInput }} font-mono-das max-w-[140px]"
                           value="{{ old('anio', $anio) }}" min="2020" max="2100" required>
                </div>

                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="{{ $claseLabel }}">Horas comprometidas por mes</p>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($meses as $numeroMes => $nombreMes)
                            <div>
                                <label for="anual_mes_{{ $numeroMes }}" class="mb-1 block text-[11.5px] font-semibold text-slate-600">
                                    {{ $nombreMes }}
                                </label>
                                <input type="number" name="horas[{{ $numeroMes }}]" id="anual_mes_{{ $numeroMes }}"
                                       class="font-mono-das w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-center text-[13px] text-slate-800 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                                       value="{{ old('horas.' . $numeroMes) }}" min="0" max="9999" step="0.5" placeholder="0">
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-3 text-[12px] text-slate-500">
                        Deja en blanco o en 0 los meses sin programación. Los meses que ya existan se actualizan
                        y conservan sus horas ejecutadas.
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
                <button type="button" data-modal-close class="{{ $claseBotonSecundario }}">Cancelar</button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-check-lg"></i> Guardar programación
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
