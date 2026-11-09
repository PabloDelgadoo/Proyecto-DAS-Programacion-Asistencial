@extends('layouts.app')

@section('title', 'Mi cumplimiento')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Tus horas programadas y ejecutadas, con la evolución de los últimos 12 meses.')

@section('actions')
    <a href="{{ route('asignacion-horas.index') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-clock-history"></i> Mis tareas
    </a>
    <a href="{{ route('asignacion-horas.index') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
        <i class="bi bi-plus-circle"></i> Registrar horas
    </a>
@endsection

@section('content')
@if(!$periodo)
    <div class="rounded-2xl border border-slate-200/80 bg-white px-6 py-14 text-center shadow-sm">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
            <i class="bi bi-graph-up"></i>
        </span>
        <h2 class="mt-4 text-[16px] font-bold text-slate-700">Todavía no tienes horas registradas</h2>
        <p class="mx-auto mt-1 max-w-md text-[13px] text-slate-500">
            Cuando tengas tareas asignadas y registres tus horas, aquí verás tu cumplimiento mensual y tu evolución.
        </p>
        <a href="{{ route('asignacion-horas.index') }}"
           class="mt-5 inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
            <i class="bi bi-clock-history"></i> Ver mis tareas
        </a>
    </div>
@else
    @php
        $colorBarra = match ($periodo->estado) {
            'adecuado' => 'bg-emerald-500',
            'seguimiento' => 'bg-amber-400',
            'critico' => 'bg-rose-500',
            default => 'bg-slate-300',
        };

        $colorPorcentaje = match ($periodo->estado) {
            'adecuado' => 'text-emerald-600',
            'seguimiento' => 'text-amber-600',
            'critico' => 'text-rose-600',
            default => 'text-slate-900',
        };

        $colorBrecha = $periodo->brecha > 0
            ? 'text-rose-600'
            : ($periodo->brecha < 0 ? 'text-emerald-600' : 'text-slate-900');
    @endphp

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Período</p>
            <p class="mt-0.5 text-[18px] font-bold text-slate-900">{{ $periodo->etiqueta_larga }}</p>
        </div>

        @if($esPeriodoActual)
            <span class="inline-flex items-center gap-1.5 rounded-md border border-teal-200 bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-teal-700">
                <i class="bi bi-calendar-check"></i> Mes en curso
            </span>
        @else
            <span class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                <i class="bi bi-clock-history"></i> Último período con datos
            </span>
        @endif
    </div>

    <div class="mb-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas programadas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ number_format($periodo->programadas, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">Comprometidas en {{ $periodo->etiqueta_larga }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas ejecutadas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-emerald-600">
                {{ number_format($periodo->ejecutadas, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">Registradas por ti</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Brecha de horas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $colorBrecha }}">
                {{ $periodo->brecha > 0 ? '+' : '' }}{{ number_format($periodo->brecha, 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">
                {{ $tareasPendientes > 0
                    ? $tareasPendientes . ($tareasPendientes === 1 ? ' tarea pendiente' : ' tareas pendientes')
                    : 'Sin tareas pendientes' }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cumplimiento</p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="font-mono-das text-[28px] font-black leading-none {{ $colorPorcentaje }}">
                    {{ number_format($periodo->porcentaje, 1, ',', '.') }}%
                </span>
                <span class="inline-flex shrink-0 items-center rounded-md border px-2 py-0.5 text-[10px] font-extrabold uppercase {{ $periodo->estado_clase }}">
                    {{ $periodo->estado_texto }}
                </span>
            </div>
            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $colorBarra }}" style="width: {{ min(100, max(0, $periodo->porcentaje)) }}%;"></div>
            </div>
        </div>
    </div>

    <div class="mb-4 rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-graph-up-arrow text-teal-600"></i>
                    Evolución de los últimos 12 meses
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    Tus horas programadas y ejecutadas por mes, con el cumplimiento como línea.
                </p>
            </div>

            <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                {{ count($serie) }} meses móviles
            </span>
        </div>

        <div class="px-4 pb-4 pt-3">
            @include('partials.grafico-serie', ['canvasId' => 'graficoMiCumplimiento', 'serie' => $serie])
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-[15px] font-bold text-slate-900">Historial mensual</h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    {{ $historial->count() }} {{ $historial->count() === 1 ? 'mes con horas registradas' : 'meses con horas registradas' }}
                </p>
            </div>

            <a href="{{ route('asignacion-horas.index') }}"
               class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teal-700 transition-colors hover:text-teal-800">
                Ver detalle de tareas <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="whitespace-nowrap px-6 py-3 text-left">Período</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Programadas</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Ejecutadas</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Brecha</th>
                        <th class="min-w-[180px] px-6 py-3 text-left">Cumplimiento</th>
                        <th class="whitespace-nowrap px-6 py-3 text-left">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @foreach($historial as $mes)
                        @php
                            $colorFila = match ($mes->estado) {
                                'adecuado' => 'bg-emerald-500',
                                'seguimiento' => 'bg-amber-400',
                                'critico' => 'bg-rose-500',
                                default => 'bg-slate-300',
                            };
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-800">
                                {{ $mes->etiqueta_larga }}
                            </td>

                            <td class="font-mono-das whitespace-nowrap px-6 py-4">
                                {{ number_format($mes->programadas, 1, ',', '.') }} h
                            </td>

                            <td class="font-mono-das whitespace-nowrap px-6 py-4">
                                {{ number_format($mes->ejecutadas, 1, ',', '.') }} h
                            </td>

                            <td class="font-mono-das whitespace-nowrap px-6 py-4 {{ $mes->brecha > 0 ? 'text-rose-600' : ($mes->brecha < 0 ? 'text-emerald-600' : 'text-slate-500') }}">
                                {{ $mes->brecha > 0 ? '+' : '' }}{{ number_format($mes->brecha, 1, ',', '.') }} h
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $colorFila }}"
                                             style="width: {{ min(100, max(0, $mes->porcentaje)) }}%;"></div>
                                    </div>
                                    <span class="font-mono-das min-w-[52px] text-[11.5px] font-semibold text-slate-600">
                                        {{ number_format($mes->porcentaje, 1, ',', '.') }}%
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase {{ $mes->estado_clase }}">
                                    {{ $mes->estado_texto }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-3">
            <p class="text-[11.5px] text-slate-500">
                Cumplimiento = horas ejecutadas ÷ horas programadas. Se considera
                <strong class="font-semibold text-rose-600">crítico</strong> bajo {{ $umbrales['amarillo'] }}%,
                <strong class="font-semibold text-amber-600">en seguimiento</strong> hasta {{ $umbrales['verde'] - 1 }}%
                y <strong class="font-semibold text-emerald-600">adecuado</strong> desde {{ $umbrales['verde'] }}%.
            </p>
        </div>
    </div>
@endif
@endsection

@push('scripts')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
@endpush
