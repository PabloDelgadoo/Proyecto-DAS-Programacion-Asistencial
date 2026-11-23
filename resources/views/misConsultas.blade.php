@extends('layouts.app')

@php
    $nombreUsuario = trim(($usuarioActual->nombre ?? '') . ' ' . ($usuarioActual->apellido ?? '')) ?: ($usuarioActual->usuario ?? 'Usuario');
    $hayFiltros = $hayFiltros ?? false;
    $tareasPendientes = $tareasPendientes ?? 0;

    $claseInput = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20';
    $claseLabel = 'mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500';

    // Estado de cada consulta según su avance del mes.
    $estadoConsulta = function ($consulta): array {
        $meta = (int) $consulta->meta_mensual;
        $hechas = (int) $consulta->realizadas;

        if ($meta <= 0) return ['Sin meta', 'border-slate-200 bg-slate-100 text-slate-600'];
        if ($hechas >= $meta) return ['Cumplida', 'border-emerald-200 bg-emerald-50 text-emerald-700'];
        if ($hechas > 0) return ['En curso', 'border-amber-200 bg-amber-50 text-amber-700'];
        return ['Sin avance', 'border-rose-200 bg-rose-50 text-rose-700'];
    };
@endphp

@section('title', 'Mis consultas')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Consultas asignadas a ' . $nombreUsuario . ' y su avance del mes.')

@section('actions')
    <a href="{{ route('asignacion-horas.index') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-clock-history"></i> Mis tareas
        @if($tareasPendientes > 0)
            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-teal-600 px-1.5 text-[10.5px] font-bold text-white">
                {{ $tareasPendientes }}
            </span>
        @endif
    </a>
@endsection

@section('content')
@php
    $agendaHoy = $agendaHoy ?? ['fecha' => '', 'bloques' => collect(), 'horas' => 0, 'cupos' => 0];
    $semaforo = $semaforo ?? null;
    $estadoBloque = [
        'terminado' => ['Terminado', 'border-slate-200 bg-slate-100 text-slate-500'],
        'en_curso' => ['En curso', 'border-teal-200 bg-teal-50 text-teal-700'],
        'pendiente' => ['Pendiente', 'border-amber-200 bg-amber-50 text-amber-700'],
    ];
    $luz = [
        'rojo' => 'bg-rose-500',
        'amarillo' => 'bg-amber-400',
        'verde' => 'bg-emerald-500',
    ];
    $textoColor = [
        'rojo' => 'text-rose-600',
        'amarillo' => 'text-amber-600',
        'verde' => 'text-emerald-600',
        'sin' => 'text-slate-400',
    ];
@endphp

<div class="mb-4 grid gap-4 lg:grid-cols-3">
    {{-- Lo que tiene que hacer hoy --}}
    <div id="agenda-hoy" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-calendar-check text-teal-600"></i>
                    Hoy en tu agenda
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">{{ $agendaHoy['fecha'] }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('registro-diario.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-3 py-1.5 text-[12px] font-semibold text-white shadow-sm transition-colors hover:bg-teal-700">
                    <i class="bi bi-pencil-square"></i> Registrar mis horas de hoy
                </a>
                <a href="{{ route('mi-agenda') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    <i class="bi bi-calendar3"></i> Ver mi agenda del mes
                </a>
            </div>
        </div>

        @if($agendaHoy['bloques']->isEmpty())
            <div class="px-6 py-10 text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[22px] text-slate-300">
                    <i class="bi bi-calendar-x"></i>
                </span>
                <h3 class="mt-3 text-[15px] font-bold text-slate-700">Hoy no tienes bloques de atención</h3>
                <p class="mx-auto mt-1 max-w-md text-[12.5px] text-slate-500">
                    Revisa tu agenda del mes para ver los próximos días con atención.
                </p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($agendaHoy['bloques'] as $bloque)
                    @php [$estadoTexto, $estadoClase] = $estadoBloque[$bloque['estado']]; @endphp
                    <div class="flex flex-wrap items-center gap-4 px-6 py-3 {{ $bloque['estado'] === 'en_curso' ? 'bg-teal-50/60' : '' }}">
                        <span class="font-mono-das min-w-[110px] text-[13px] font-bold text-teal-700">
                            {{ $bloque['inicio'] }} – {{ $bloque['fin'] }}
                        </span>
                        <span class="flex-1 text-[13px] font-semibold text-slate-800">{{ $bloque['actividad'] }}</span>
                        <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">
                            <i class="bi bi-ticket-perforated"></i>
                            {{ $bloque['cupos'] }} {{ $bloque['cupos'] === 1 ? 'cupo' : 'cupos' }}
                        </span>
                        <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase {{ $estadoClase }}">
                            {{ $estadoTexto }}
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-4 border-t border-slate-100 bg-slate-50 px-6 py-3 text-[12px] text-slate-500">
                <span><strong class="font-mono-das text-slate-700">{{ number_format($agendaHoy['horas'], 1, ',', '.') }} h</strong> de atención hoy</span>
                <span><strong class="font-mono-das text-slate-700">{{ $agendaHoy['cupos'] }}</strong> {{ $agendaHoy['cupos'] === 1 ? 'cupo' : 'cupos' }} en total</span>
            </div>
        @endif
    </div>

    {{-- Semáforo de cumplimiento personal --}}
    @if($semaforo)
        <div id="mi-semaforo" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                <i class="bi bi-stoplights text-teal-600"></i>
                Mi semáforo de cumplimiento
            </h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">Horas ejecutadas de tus tareas de {{ $semaforo['periodo'] }}</p>

            <div class="mt-4 flex items-center gap-4">
                <div class="flex flex-col gap-1.5 rounded-xl bg-slate-800 p-2">
                    @foreach(['rojo', 'amarillo', 'verde'] as $c)
                        <span class="h-4 w-4 rounded-full {{ $semaforo['estado'] === $c ? $luz[$c] : 'bg-slate-700' }}"></span>
                    @endforeach
                </div>
                <div>
                    <span class="font-mono-das block text-[28px] font-black leading-none {{ $textoColor[$semaforo['estado']] }}">
                        {{ $semaforo['tareas'] > 0 ? $semaforo['porcentaje'] . '%' : '—' }}
                    </span>
                    <p class="mt-1 text-[12px] text-slate-600">{{ $semaforo['mensaje'] }}</p>
                </div>
            </div>

            @if($semaforo['tareas'] > 0)
                <div class="mt-4 space-y-1 text-[12px] text-slate-500">
                    <p>Horas: <strong class="font-mono-das text-slate-700">{{ number_format($semaforo['ejecutadas'], 1, ',', '.') }} de {{ number_format($semaforo['programadas'], 1, ',', '.') }} h</strong></p>
                    <p>A esta altura del mes deberías llevar cerca del <strong class="font-mono-das text-slate-700">{{ $semaforo['esperado'] }}%</strong></p>
                    <p>Tareas: {{ $semaforo['conteo']['verde'] }} en verde · {{ $semaforo['conteo']['amarillo'] }} en amarillo · {{ $semaforo['conteo']['rojo'] }} en rojo</p>
                </div>
                <p class="mt-3 border-t border-slate-100 pt-2 text-[11px] text-slate-400">
                    Verde: {{ $semaforo['umbrales']['verde'] }}% o más · Amarillo: {{ $semaforo['umbrales']['amarillo'] }}% a {{ $semaforo['umbrales']['verde'] - 1 }}% · Rojo: menos de {{ $semaforo['umbrales']['amarillo'] }}%
                </p>
            @endif
        </div>
    @endif
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Consultas asignadas</p>
        <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
            {{ number_format($metricas['asignadas'], 0, ',', '.') }}
        </span>
        <p class="mt-3 text-[12px] text-slate-500">Asignadas por el administrador</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Meta mensual total</p>
        <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
            {{ number_format($metricas['meta'], 0, ',', '.') }}
        </span>
        <p class="mt-3 text-[12px] text-slate-500">Atenciones comprometidas</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Realizadas</p>
        <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-emerald-600">
            {{ number_format($metricas['realizadas'], 0, ',', '.') }}
        </span>
        <p class="mt-3 text-[12px] text-slate-500">Registradas este mes</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cumplimiento</p>
        <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">
            {{ $metricas['cumplimiento'] }}%
        </span>
        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-teal-500" style="width: {{ min(100, max(0, $metricas['cumplimiento'])) }}%;"></div>
        </div>
        <p class="mt-2 text-[12px] text-slate-500">
            {{ $metricas['cumplidas'] }} de {{ $metricas['asignadas'] }} cumplidas
        </p>
    </div>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div>
            <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                <i class="bi bi-clipboard-check text-teal-600"></i>
                Consultas del mes
            </h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">
                {{ $consultas->count() }} {{ $consultas->count() === 1 ? 'consulta asignada' : 'consultas asignadas' }}
                @if($hayFiltros) que coinciden con los filtros @endif
            </p>
        </div>

        @if($hayFiltros)
            <a href="{{ route('mis-consultas') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                <i class="bi bi-x-lg"></i> Ver todas
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('mis-consultas') }}" class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-[220px] flex-1">
                <label class="{{ $claseLabel }}">Buscar</label>
                <div class="relative">
                    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[13px] text-slate-400"></i>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" maxlength="100"
                           placeholder="Buscar en mis consultas…" class="{{ $claseInput }} pl-9">
                </div>
            </div>

            <div class="min-w-[200px]">
                <label class="{{ $claseLabel }}">Estado</label>
                <select name="estado" class="{{ $claseInput }}">
                    <option value="">Todos los estados</option>
                    <option value="cumplida" @selected(request('estado') === 'cumplida')>Cumplida</option>
                    <option value="en_curso" @selected(request('estado') === 'en_curso')>En curso</option>
                    <option value="sin_avance" @selected(request('estado') === 'sin_avance')>Sin avance</option>
                </select>
            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                <i class="bi bi-funnel"></i> Filtrar
            </button>

            @if($hayFiltros)
                <a href="{{ route('mis-consultas') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50"
                   title="Quitar filtros">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>

    @if($consultas->isEmpty())
        <div class="px-6 py-14 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                <i class="bi bi-inbox"></i>
            </span>
            @if($hayFiltros)
                <h2 class="mt-4 text-[16px] font-bold text-slate-700">No hay consultas que coincidan con los filtros</h2>
                <p class="mx-auto mt-1 max-w-md text-[13px] text-slate-500">
                    Ajusta la búsqueda o el estado para ver tus consultas asignadas.
                </p>
            @else
                <h2 class="mt-4 text-[16px] font-bold text-slate-700">Aún no tienes consultas asignadas</h2>
                <p class="mx-auto mt-1 max-w-md text-[13px] text-slate-500">
                    Tu avance de horas y tareas está en Mis tareas.
                </p>
                <a href="{{ route('asignacion-horas.index') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                    <i class="bi bi-clock-history"></i> Ir a mis tareas
                </a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[12px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3 text-left">Consulta</th>
                        <th class="px-6 py-3 text-center">Meta mensual</th>
                        <th class="px-6 py-3 text-center">Realizadas</th>
                        <th class="px-6 py-3 text-center">Pendientes</th>
                        <th class="min-w-[180px] px-6 py-3 text-left">Avance</th>
                        <th class="px-6 py-3 text-left">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @foreach($consultas as $consulta)
                        @php
                            $meta = (int) ($consulta->meta_mensual ?? 0);
                            $hechas = (int) ($consulta->realizadas ?? 0);
                            $avance = $meta > 0 ? min(100, (int) round($hechas / $meta * 100)) : 0;
                            [$estadoTexto, $estadoClase] = $estadoConsulta($consulta);
                        @endphp

                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $consulta->nombre ?? 'Sin nombre' }}</td>
                            <td class="font-mono-das px-6 py-4 text-center">{{ number_format($meta, 0, ',', '.') }}</td>
                            <td class="font-mono-das px-6 py-4 text-center">{{ number_format($hechas, 0, ',', '.') }}</td>
                            <td class="font-mono-das px-6 py-4 text-center">{{ number_format(max(0, $meta - $hechas), 0, ',', '.') }}</td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $meta > 0 && $hechas >= $meta ? 'bg-emerald-500' : 'bg-teal-500' }}"
                                             style="width: {{ $avance }}%;"></div>
                                    </div>
                                    <span class="font-mono-das min-w-[52px] text-[11.5px] font-semibold text-slate-600">
                                        {{ $avance }}%
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase {{ $estadoClase }}">
                                    {{ $estadoTexto }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
