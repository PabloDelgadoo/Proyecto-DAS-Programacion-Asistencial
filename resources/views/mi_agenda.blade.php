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
            <p class="mt-3 text-[12px] text-slate-500">carga semanal de atención</p>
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
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-7">
            @foreach($dias as $numero => $nombreDia)
                @php
                    $bloques = $porDia->get($numero, collect());
                    $horasDia = $bloques->sum(fn ($bloque) => $bloque->duracionHoras());
                @endphp

                <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-slate-50 px-4 py-3">
                        <p class="text-[12px] font-extrabold uppercase tracking-wider text-slate-600">{{ $nombreDia }}</p>
                        <p class="font-mono-das mt-0.5 text-[11.5px] text-slate-400">
                            {{ $horasDia > 0 ? number_format($horasDia, 1, ',', '.') . ' h' : 'Sin horas' }}
                        </p>
                    </div>

                    <div class="flex flex-1 flex-col gap-2 p-3">
                        @forelse($bloques as $bloque)
                            <div class="rounded-xl border border-teal-100 bg-teal-50/60 p-3">
                                @if($bloque->esFechaUnica())
                                    <p class="mb-1 text-[10.5px] font-bold uppercase tracking-wider text-teal-600">
                                        {{ $bloque->etiquetaDia() }}
                                    </p>
                                @endif
                                <p class="font-mono-das text-[12px] font-bold text-teal-700">
                                    {{ $hora($bloque->hora_inicio) }} – {{ $hora($bloque->hora_fin) }}
                                </p>
                                <p class="mt-1 text-[13px] font-semibold leading-snug text-slate-800">
                                    {{ $bloque->actividad?->nombre ?? 'Sin actividad' }}
                                </p>
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-md bg-white/80 px-2 py-0.5 text-[10.5px] font-bold text-teal-700">
                                        <i class="bi bi-ticket-perforated"></i>
                                        {{ $bloque->cupos }} {{ $bloque->cupos === 1 ? 'cupo' : 'cupos' }}
                                    </span>
                                    <span class="font-mono-das text-[10.5px] text-slate-400">
                                        {{ number_format($bloque->horasDelMes(), 1, ',', '.') }} h/mes
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="flex flex-1 items-center justify-center py-4 text-center text-[11.5px] text-slate-400">
                                Sin bloques
                            </p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[12.5px] text-slate-500">
            <i class="bi bi-info-circle mr-1 text-slate-400"></i>
            Tu agenda es de solo lectura. Los cambios los realiza el administrador del sistema.
        </div>
    @endif
</div>
@endsection
