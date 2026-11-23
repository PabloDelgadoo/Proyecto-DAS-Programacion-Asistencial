@extends('layouts.app')

@php
    $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
        'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $diasSemana = [1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];

    $h = fn ($valor) => rtrim(rtrim(number_format((float) $valor, 2, ',', '.'), '0'), ',') . ' h';
    $fechaLarga = fn ($f) => ucfirst($diasSemana[$f->isoWeekday()]) . ' ' . $f->day . ' de ' . $meses[$f->month];
    $esHoy = $fecha->isSameDay($hoy);
    $periodo = ucfirst($meses[$fecha->month]) . ' ' . $fecha->year;
@endphp

@section('title', 'Registro diario')
@section('section_number', '01')
@section('section_name', 'Operación')
@section('subtitle', 'Anota las horas que cumpliste en el día, repartidas en tus tareas del mes.')

@section('actions')
    <a href="{{ route('mi-agenda') }}"
       class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
        <i class="bi bi-calendar-week"></i> Mi agenda
    </a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Avance del mes --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Programadas del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $h($resumen['programadas']) }}</span>
            <p class="mt-3 text-[12px] text-slate-500">{{ $tareas->count() }} {{ $tareas->count() === 1 ? 'tarea' : 'tareas' }} en {{ $periodo }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Cumplidas</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-teal-600">{{ $h($resumen['cumplidas']) }}</span>
            <p class="mt-3 text-[12px] text-slate-500">registradas hasta hoy</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Pendientes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none text-slate-900">{{ $h($resumen['pendientes']) }}</span>
            <p class="mt-3 text-[12px] text-slate-500">para completar el mes</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Avance del mes</p>
            <span class="font-mono-das mt-2 block text-[28px] font-black leading-none {{ $resumen['mes_cumplido'] ? 'text-emerald-600' : 'text-slate-900' }}">{{ $resumen['porcentaje'] }}%</span>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $resumen['mes_cumplido'] ? 'bg-emerald-500' : 'bg-teal-600' }}" style="width: {{ $resumen['porcentaje'] }}%"></div>
            </div>
        </div>
    </div>

    @if($resumen['mes_cumplido'])
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-800 shadow-sm">
            <i class="bi bi-trophy text-[22px]"></i>
            <div>
                <p class="text-[15px] font-bold">¡Cumpliste todas tus horas de {{ $periodo }}!</p>
                <p class="mt-0.5 text-[12.5px]">Completaste las {{ $h($resumen['programadas']) }} programadas. Te llegó un aviso en Notificaciones.</p>
            </div>
        </div>
    @endif

    {{-- Formulario del día --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <form method="GET" action="{{ route('registro-diario.index') }}"
              class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-pencil-square text-teal-600"></i>
                    {{ $esHoy ? 'Mis horas de hoy' : 'Mis horas del día' }}
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">
                    {{ $fechaLarga($fecha) }} · llevas {{ $h($horasDelDia) }} registradas ese día
                </p>
            </div>
            <div class="flex flex-wrap items-end gap-2">
                <div>
                    <label for="fecha-ver" class="mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Día</label>
                    <input id="fecha-ver" type="date" name="fecha" value="{{ $fecha->toDateString() }}"
                           min="{{ $minFecha->toDateString() }}" max="{{ $hoy->toDateString() }}"
                           onchange="this.form.submit()"
                           class="font-mono-das rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </div>
                @unless($esHoy)
                    <a href="{{ route('registro-diario.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-[12.5px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                        <i class="bi bi-arrow-counterclockwise"></i> Volver a hoy
                    </a>
                @endunless
            </div>
        </form>

        @if($tareas->isEmpty())
            <div class="px-6 py-12 text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[22px] text-slate-300">
                    <i class="bi bi-clipboard-x"></i>
                </span>
                <h3 class="mt-3 text-[15px] font-bold text-slate-700">No tienes tareas en {{ $periodo }}</h3>
                <p class="mx-auto mt-1 max-w-md text-[12.5px] text-slate-500">
                    Cuando el administrador te asigne tareas para este mes, podrás registrar aquí tus horas de cada día.
                </p>
            </div>
        @else
            <form method="POST" action="{{ route('registro-diario.store') }}">
                @csrf
                <input type="hidden" name="fecha" value="{{ $fecha->toDateString() }}">

                @if($errors->any())
                    <div class="mx-6 mt-4 rounded-xl border-l-4 border-rose-500 bg-rose-50 p-4 text-[13px] text-rose-800">
                        <p class="font-bold">No se guardó el registro:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-slate-200 bg-slate-50 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Tarea</th>
                                <th class="px-4 py-3">Avance</th>
                                <th class="px-4 py-3">Pendiente</th>
                                <th class="px-4 py-3">Según agenda</th>
                                <th class="px-6 py-3" style="width: 160px;">Horas del día</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($tareas as $tarea)
                                @php
                                    $programadas = (float) $tarea->horas_programadas;
                                    $ejecutadas = (float) $tarea->horas_ejecutadas;
                                    $pendiente = max(0, $programadas - $ejecutadas);
                                    $pct = $programadas > 0 ? (int) min(100, floor($ejecutadas / $programadas * 100)) : 0;
                                    $sugerida = $sugeridas[$tarea->actividad_id] ?? null;
                                    $completa = $pendiente <= 0;
                                @endphp
                                <tr class="{{ $errors->has('horas.' . $tarea->id) ? 'bg-rose-50' : '' }}">
                                    <td class="px-6 py-3">
                                        <p class="font-semibold text-slate-800">{{ $tarea->actividad?->nombre ?? 'Sin actividad' }}</p>
                                        @if($tarea->fecha_limite)
                                            <p class="text-[11.5px] text-slate-500">Fecha límite: {{ $tarea->fecha_limite->format('d/m/Y') }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="font-mono-das text-slate-700">{{ $h($ejecutadas) }} de {{ $h($programadas) }}</span>
                                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100" style="width: 112px;">
                                            <div class="h-full rounded-full {{ $completa ? 'bg-emerald-500' : 'bg-teal-600' }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($completa)
                                            <span class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                                                <i class="bi bi-check2"></i> Completa
                                            </span>
                                        @else
                                            <span class="font-mono-das font-semibold text-slate-800">{{ $h($pendiente) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($sugerida && !$completa)
                                            <button type="button"
                                                    onclick="document.getElementById('horas-{{ $tarea->id }}').value = '{{ min($sugerida, $pendiente) }}'"
                                                    class="inline-flex items-center gap-1 rounded-md border border-teal-200 bg-teal-50 px-2 py-0.5 text-[11.5px] font-bold text-teal-700 transition-colors hover:bg-teal-100">
                                                <i class="bi bi-calendar-check"></i> Usar {{ $h(min($sugerida, $pendiente)) }}
                                            </button>
                                        @else
                                            <span class="text-[12px] text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3">
                                        <input id="horas-{{ $tarea->id }}" type="number" name="horas[{{ $tarea->id }}]"
                                               value="{{ old('horas.' . $tarea->id) }}"
                                               min="0" max="{{ min(24, $pendiente) }}" step="0.25" placeholder="0"
                                               @disabled($completa)
                                               class="font-mono-das w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 {{ $completa ? 'bg-slate-50 text-slate-400' : '' }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-end justify-between gap-3 border-t border-slate-100 px-6 py-4">
                    <div class="min-w-[240px] flex-1">
                        <label for="comentario" class="mb-1.5 block text-[11.5px] font-bold uppercase tracking-wider text-slate-500">Comentario (opcional)</label>
                        <input id="comentario" type="text" name="comentario" maxlength="255" value="{{ old('comentario') }}"
                               placeholder="Ej.: atención en box 3, reemplazo de turno"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none transition-colors focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[12px] text-slate-500">Puedes registrar hasta {{ $h($disponiblesDia) }} más ese día</span>
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-all hover:bg-teal-700">
                            <i class="bi bi-check2-circle"></i> Guardar horas del día
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>

    {{-- Registros del día elegido --}}
    @if($delDia->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                    <i class="bi bi-list-check text-teal-600"></i>
                    Lo registrado el {{ $fecha->format('d/m/Y') }}
                </h2>
                <p class="mt-0.5 text-[12.5px] text-slate-500">Si te equivocaste, quita el registro y vuelve a ingresarlo.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($delDia as $registro)
                    <div class="flex flex-wrap items-center gap-4 px-6 py-3">
                        <span class="font-mono-das min-w-[52px] text-[13px] font-bold text-teal-700">{{ $h($registro->horas) }}</span>
                        <div class="flex-1">
                            <p class="text-[13px] font-semibold text-slate-800">{{ $registro->asignacion?->actividad?->nombre ?? 'Tarea eliminada' }}</p>
                            @if($registro->comentario)
                                <p class="text-[12px] text-slate-500">{{ $registro->comentario }}</p>
                            @endif
                        </div>
                        <span class="text-[11.5px] text-slate-400">a las {{ $registro->created_at?->timezone('America/Santiago')->format('H:i') }}</span>
                        <form method="POST" action="{{ route('registro-diario.destroy', $registro) }}"
                              onsubmit="return confirm('¿Quitar este registro de {{ $h($registro->horas) }}? Las horas se descontarán de la tarea.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[12px] font-semibold text-slate-600 transition-colors hover:bg-slate-50">
                                <i class="bi bi-trash3"></i> Quitar
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Historial del mes --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                <i class="bi bi-clock-history text-teal-600"></i>
                Historial de {{ $periodo }}
            </h2>
            <p class="mt-0.5 text-[12.5px] text-slate-500">Las horas que registraste cada día del mes.</p>
        </div>

        @if($historial->isEmpty())
            <p class="px-6 py-8 text-center text-[13px] text-slate-500">Todavía no registras horas este mes.</p>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($historial as $dia)
                    <a href="{{ route('registro-diario.index', ['fecha' => $dia['fecha']->toDateString()]) }}"
                       class="flex flex-wrap items-center gap-4 px-6 py-3 transition-colors hover:bg-slate-50 {{ $dia['fecha']->isSameDay($fecha) ? 'bg-teal-50/60' : '' }}">
                        <span class="min-w-[180px] text-[13px] font-semibold text-slate-800">{{ $fechaLarga($dia['fecha']) }}</span>
                        <span class="font-mono-das min-w-[52px] text-[13px] font-bold text-teal-700">{{ $h($dia['horas']) }}</span>
                        <span class="flex flex-1 flex-wrap gap-1.5">
                            @foreach($dia['detalle'] as $registro)
                                <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11.5px] text-slate-600">
                                    {{ $registro->asignacion?->actividad?->nombre ?? 'Tarea' }}: {{ $h($registro->horas) }}
                                </span>
                            @endforeach
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
