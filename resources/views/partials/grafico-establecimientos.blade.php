{{-- Gráfico horizontal: cumplimiento (%) por establecimiento con colores de semáforo.
     Requiere Chart.js cargado previamente y $filas con ->etiqueta_corta, ->porcentaje y ->estado_hex. --}}
@php
    $filas = collect($filas)->values();
    $altura = $altura ?? max(220, $filas->count() * 30 + 50);

    $datosGrafico = $filas->map(fn ($fila) => [
        'etiqueta' => $fila->etiqueta_corta,
        'porcentaje' => round((float) $fila->porcentaje, 1),
        'color' => $fila->estado_hex,
    ])->values()->all();
@endphp

@if($filas->isNotEmpty())
    <div style="position: relative; height: {{ $altura }}px;">
        <canvas id="{{ $canvasId }}" role="img" aria-label="Cumplimiento por establecimiento"></canvas>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var canvas = document.getElementById(@json($canvasId));
            if (!canvas || typeof Chart === 'undefined') return;

            var filas = @json($datosGrafico);

            var numero = new Intl.NumberFormat('es-CL', { maximumFractionDigits: 1 });

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: filas.map(function (fila) { return fila.etiqueta; }),
                    datasets: [{
                        label: 'Cumplimiento (%)',
                        data: filas.map(function (fila) { return fila.porcentaje; }),
                        backgroundColor: filas.map(function (fila) { return fila.color; }),
                        borderRadius: 4,
                        maxBarThickness: 16,
                    }],
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 450 },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (contexto) {
                                    return ' ' + numero.format(contexto.parsed.x) + ' %';
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            suggestedMax: 100,
                            grid: { color: 'rgba(148, 163, 184, 0.18)' },
                            ticks: {
                                color: '#64748b',
                                font: { size: 10 },
                                callback: function (valor) { return valor + '%'; },
                            },
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: '#475569', font: { size: 10 } },
                        },
                    },
                },
            });
        });
    </script>
@else
    <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/60 text-center"
         style="height: {{ $altura }}px;">
        <i class="bi bi-building text-2xl text-slate-300"></i>
        <p class="mt-2 text-[12.5px] font-semibold text-slate-500">Sin establecimientos con datos</p>
        <p class="text-[12px] text-slate-400">Ajusta los filtros o registra programación.</p>
    </div>
@endif
