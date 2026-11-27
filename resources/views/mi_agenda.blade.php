@extends('layouts.app')

@php
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
        4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
        7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre',
        10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    $dias = \App\Models\Agenda::DIAS;
    $hora = fn ($valor) => substr((string) $valor, 0, 5);
@endphp

@section('title', 'Mi agenda')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Tus bloques de atención programados para el mes, organizados por día.')

@section('actions')
    <a href="{{ route('asignacion-horas.index') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-clock-history"></i> Mis tareas
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('mi-agenda') }}"
          class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-[150px]">
                <label class="mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Mes</label>
                <select name="mes"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    @foreach($meses as $numero => $nombreMes)
                        <option value="{{ $numero }}" @selected($mes === $numero)>{{ $nombreMes }}</option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-[110px]">
                <label class="mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Año</label>
                <input type="number" name="anio" value="{{ $anio }}" min="2020" max="2100"
                       class="font-mono-das w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-funnel"></i> Ver agenda
                </button>
                <span class="rounded-md border border-teal-200 bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-teal-700">
                    {{ $meses[$mes] }} {{ $anio }}
                </span>
            </div>
        </div>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Bloques del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $totales['bloques'] }}</span>
            <p class="mt-3 text-[12px] text-slate-500">semanales o de una fecha puntual</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas por semana</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-teal-600">
                {{ number_format($totales['horas_semana'], 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">promedio semanal de atención</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Horas del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ number_format($totales['horas_mes'], 1, ',', '.') }} h
            </span>
            <p class="mt-3 text-[12px] text-slate-500">según los días hábiles del mes</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cupos del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
                {{ number_format($totales['cupos_mes'], 0, ',', '.') }}
            </span>
            <p class="mt-3 text-[12px] text-slate-500">atenciones ofrecidas</p>
        </div>
    </div>

    @if($agendas->isEmpty())
        <div class="rounded-2xl border border-slate-200/80 bg-white px-6 py-14 text-center shadow-sm">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                <i class="bi bi-calendar-x"></i>
            </span>
            <h2 class="mt-4 text-[16px] font-bold text-slate-700">Sin agenda para {{ $meses[$mes] }} {{ $anio }}</h2>
            <p class="mx-auto mt-1 max-w-md text-[13px] text-slate-500">
                La agenda la administra la coordinación DAS. Si necesitas cambios en tus bloques, contacta al administrador.
            </p>
        </div>
    @else
        @php
            $diasCortos = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];
            $resumenBloque = fn ($bloque) => $hora($bloque->hora_inicio) . ' – ' . $hora($bloque->hora_fin);
        @endphp

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                        <i class="bi bi-calendar3 text-teal-600"></i>
                        Calendario de {{ $meses[$mes] }} {{ $anio }}
                    </h2>
                    <p class="mt-0.5 text-[12.5px] text-slate-500">
                        {{ $diasConAtencion }} {{ $diasConAtencion === 1 ? 'día' : 'días' }} con atención este mes
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-[11.5px] text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span> Hoy</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full border border-teal-200 bg-teal-50"></span> Bloque de atención</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span> Fin de semana</span>
                </div>
            </div>

            {{-- Vista de calendario (pantallas medianas y grandes) --}}
            <div class="hidden md:block">
                <div style="grid-template-columns: repeat(7, minmax(0, 1fr));" class="grid border-b border-slate-200 bg-slate-50">
                    @foreach($diasCortos as $numero => $corto)
                        <div class="px-3 py-2 text-center text-[11px] font-extrabold uppercase tracking-wider {{ $numero >= 6 ? 'text-slate-400' : 'text-slate-600' }}">
                            {{ $corto }}
                        </div>
                    @endforeach
                </div>

                @foreach($semanas as $semana)
                    <div style="grid-template-columns: repeat(7, minmax(0, 1fr));" class="grid divide-x divide-slate-100 border-b border-slate-100">
                        @foreach($semana as $dia)
                            <div style="min-height: 118px;" class="p-2 {{ !$dia['del_mes'] ? 'bg-slate-50/60' : ($dia['es_hoy'] ? 'bg-teal-50/60' : ($dia['fin_de_semana'] ? 'bg-slate-50' : 'bg-white')) }}">
                                @if($dia['del_mes'])
                                    <div class="mb-1.5 flex items-center justify-between gap-1">
                                        <span class="font-mono-das inline-flex h-6 min-w-6 items-center justify-center rounded-full px-1.5 text-[12px] font-bold {{ $dia['es_hoy'] ? 'bg-teal-600 text-white' : ($dia['fin_de_semana'] ? 'text-slate-400' : 'text-slate-700') }}">
                                            {{ $dia['fecha']->day }}
                                        </span>
                                        @if($dia['horas'] > 0)
                                            <span class="font-mono-das text-[10.5px] font-semibold text-slate-400">
                                                {{ number_format($dia['horas'], 1, ',', '.') }} h
                                            </span>
                                        @endif
                                    </div>

                                    <div class="space-y-1">
                                        @foreach($dia['bloques'] as $bloque)
                                            <div class="rounded-md border border-teal-100 bg-teal-50 px-1.5 py-1"
                                                 title="{{ $bloque->esFechaUnica() ? $bloque->etiquetaDia() . ' · ' : '' }}{{ $resumenBloque($bloque) }} · {{ $bloque->actividad?->nombre ?? 'Sin actividad' }} · {{ $bloque->cupos }} {{ $bloque->cupos === 1 ? 'cupo' : 'cupos' }}{{ $bloque->observacion ? ' · ' . $bloque->observacion : '' }}">
                                                <p class="font-mono-das text-[10.5px] font-bold leading-tight text-teal-700">{{ $resumenBloque($bloque) }}</p>
                                                <p class="truncate text-[11px] font-semibold leading-tight text-slate-700">{{ $bloque->actividad?->nombre ?? 'Sin actividad' }}</p>
                                                @if($bloque->observacion)
                                                    <p class="truncate text-[10.5px] leading-tight text-slate-500"><i class="bi bi-info-circle"></i> {{ $bloque->observacion }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            {{-- Vista de lista (celulares) --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach($semanas as $semana)
                    @foreach($semana as $dia)
                        @continue(!$dia['del_mes'])
                        <div class="flex gap-3 px-4 py-3 {{ $dia['es_hoy'] ? 'bg-teal-50/60' : '' }}">
                            <div class="w-12 shrink-0 text-center">
                                <p class="text-[10.5px] font-bold uppercase {{ $dia['fin_de_semana'] ? 'text-slate-400' : 'text-slate-500' }}">{{ $diasCortos[$dia['fecha']->isoWeekday()] }}</p>
                                <p class="font-mono-das text-[18px] font-black leading-tight {{ $dia['es_hoy'] ? 'text-teal-600' : 'text-slate-800' }}">{{ $dia['fecha']->day }}</p>
                            </div>
                            <div class="flex-1 space-y-1">
                                @forelse($dia['bloques'] as $bloque)
                                    <div class="rounded-md border border-teal-100 bg-teal-50 px-2 py-1">
                                        <span class="font-mono-das text-[11px] font-bold text-teal-700">{{ $resumenBloque($bloque) }}</span>
                                        <span class="text-[12px] font-semibold text-slate-700">· {{ $bloque->actividad?->nombre ?? 'Sin actividad' }}</span>
                                        @if($bloque->observacion)
                                            <p class="text-[11.5px] text-slate-500"><i class="bi bi-info-circle"></i> {{ $bloque->observacion }}</p>
                                        @endif
                                    </div>
                                @empty
                                    <p class="pt-1 text-[12px] text-slate-400">Sin bloques</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[12.5px] text-slate-500">
            <i class="bi bi-info-circle mr-1 text-slate-400"></i>
            Tu agenda es de solo lectura. Los cambios los realiza el administrador del sistema.
        </div>
    @endif
</div>
@endsection
