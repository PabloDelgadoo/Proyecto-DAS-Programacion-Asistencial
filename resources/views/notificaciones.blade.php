@extends('layouts.app')

@php
    $esAdmin = $esAdmin ?? true;

    // Traduce los tonos del modelo (definidos para Bootstrap) a clases Tailwind.
    $tonoNotificacion = function (string $tono): string {
        return match ($tono) {
            'notif-verde' => 'border-emerald-200 bg-emerald-50 text-emerald-600',
            'notif-amarillo' => 'border-amber-200 bg-amber-50 text-amber-600',
            'notif-rojo' => 'border-rose-200 bg-rose-50 text-rose-600',
            default => 'border-sky-200 bg-sky-50 text-sky-600',
        };
    };
@endphp

@section('title', 'Notificaciones')
@section('section_number', $esAdmin ? '03' : '01')
@section('section_name', $esAdmin ? 'Control' : 'Operación')
@section('subtitle', $esAdmin
    ? 'Avisos sobre las tareas asignadas: cuando se completan y cuando se acerca o pasa su fecha límite.'
    : 'Avisos sobre tus tareas: cuando se te asigna una nueva y cuando se acerca su fecha límite.')

@section('actions')
    @if($totalNoLeidas > 0)
        <form action="{{ route('notificaciones.leer-todas') }}" method="POST">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-slate-800 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-colors hover:bg-slate-900">
                <i class="bi bi-check2-all"></i> Marcar todas como leídas
            </button>
        </form>
    @endif
@endsection

@section('content')
<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div class="flex flex-wrap gap-1.5">
            <a href="{{ route('notificaciones.index') }}"
               class="inline-flex items-center rounded-full px-3.5 py-1.5 text-[13px] font-semibold transition-colors {{ $soloNoLeidas ? 'bg-slate-100 text-slate-600 hover:text-slate-900' : 'bg-teal-600 text-white' }}">
                Todas
            </a>
            <a href="{{ route('notificaciones.index', ['ver' => 'no_leidas']) }}"
               class="inline-flex items-center rounded-full px-3.5 py-1.5 text-[13px] font-semibold transition-colors {{ $soloNoLeidas ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' }}">
                No leídas ({{ $totalNoLeidas }})
            </a>
        </div>

        <p class="text-[12.5px] text-slate-500">
            {{ $notificaciones->total() }} {{ $notificaciones->total() === 1 ? 'aviso' : 'avisos' }}
            @if($soloNoLeidas) sin leer @endif
        </p>
    </div>

    @forelse($notificaciones as $notif)
        @php($estilo = $notif->estilo())

        <div class="flex items-start gap-3.5 border-b border-slate-100 px-6 py-4 last:border-b-0 {{ $notif->leida_at ? '' : 'bg-teal-50' }}">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border text-[18px] {{ $tonoNotificacion($estilo['tono']) }}">
                <i class="bi {{ $estilo['icono'] }}"></i>
            </span>

            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5 text-[13.5px] font-bold text-slate-800">
                    <span class="truncate">{{ $notif->titulo }}</span>
                    @unless($notif->leida_at)
                        <span class="h-2 w-2 shrink-0 rounded-full bg-teal-500" title="Sin leer"></span>
                    @endunless
                </div>
                <p class="mt-0.5 text-[13px] text-slate-600">{{ $notif->mensaje }}</p>
                <p class="mt-1 text-[12px] text-slate-400">
                    {{ $notif->created_at->locale('es')->diffForHumans() }}
                    · {{ $notif->created_at->copy()->timezone('America/Santiago')->format('d/m/Y H:i') }}
                </p>
            </div>

            <form action="{{ route('notificaciones.leer', $notif) }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[12px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    Ver tarea <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    @empty
        <div class="px-6 py-14 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[24px] text-slate-300">
                <i class="bi bi-bell-slash"></i>
            </span>
            <h2 class="mt-4 text-[16px] font-bold text-slate-700">
                {{ $soloNoLeidas ? 'No tienes notificaciones sin leer' : 'Todavía no hay notificaciones' }}
            </h2>
            <p class="mx-auto mt-1 max-w-md text-[13px] text-slate-500">
                @if($soloNoLeidas)
                    Cuando llegue un aviso nuevo aparecerá aquí.
                @else
                    Aparecerán aquí cuando una tarea se complete o se acerque su fecha límite.
                @endif
            </p>
        </div>
    @endforelse

    @if($notificaciones->hasPages())
        <div class="border-t border-slate-100 px-6 py-4">
            {{ $notificaciones->onEachSide(1)->links() }}
        </div>
    @endif
</div>

<p class="mt-3 flex items-start gap-1.5 text-[12.5px] text-slate-500">
    <i class="bi bi-info-circle mt-0.5"></i>
    <span>
        @if($esAdmin)
            Se avisa cuando faltan {{ $diasAviso }} días o menos para la fecha límite de una tarea sin completar.
        @else
            Te avisamos cuando se te asigna una tarea, una semana antes de su fecha límite y cuando faltan {{ $diasAviso }} días o menos.
        @endif
    </span>
</p>
@endsection
