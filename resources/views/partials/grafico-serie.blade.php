{{-- Gráfico de barras: horas programadas vs ejecutadas, con línea de cumplimiento.
     Requiere Chart.js cargado previamente y la variable $serie (array de meses). --}}
@php
    $altura = $altura ?? 270;
    $tieneDatos = $tieneDatos ?? collect($serie)->contains(fn ($mes) => $mes->tiene_datos);

    $datosGrafico = [
        'etiquetas' => array_map(fn ($mes) => $mes->etiqueta, $serie),
        'programadas' => array_map(fn ($mes) => round((float) $mes->programadas, 2), $serie),
        'ejecutadas' => array_map(fn ($mes) => round((float) $mes->ejecutadas, 2), $serie),
        'porcentajes' => array_map(fn ($mes) => (float) $mes->porcentaje, $serie),
    ];
@endphp

@if($tieneDatos)
    <div style="position: relative; height: {{ $altura }}px;">
        <canvas id="{{ $canvasId }}" role="img" aria-label="Horas programadas y ejecutadas de los últimos meses"></canvas>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var canvas = document.getElementById(@json($canvasId));
            if (!canvas || typeof Chart === 'undefined') return;

            var datos = @json($datosGrafico);
            var numero = new Intl.NumberFormat('es-CL', { maximumFractionDigits: 1 });

            new Chart(canvas, {
                data: {
                    labels: datos.etiquetas,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Programadas (h)',
                            data: datos.programadas,
                            backgroundColor: '#cbd5e1',
                            borderColor: '#94a3b8',
                            borderWidth: 1,
                            borderRadius: 4,
                            maxBarThickness: 22,
                            order: 2,
                        },
                        {
                            type: 'bar',
                            label: 'Ejecutadas (h)',
                            data: datos.ejecutadas,
                            backgroundColor: '#14b8a6',
                            borderColor: '#0f766e',
                            borderWidth: 1,
                            borderRadius: 4,
                            maxBarThickness: 22,
                            order: 2,
                        },
                        {
                            type: 'line',
                            label: 'Cumplimiento (%)',
                            data: datos.porcentajes,
                            yAxisID: 'y1',
                            borderColor: '#0f766e',
                            backgroundColor: 'rgba(15, 118, 110, 0.08)',
                            pointBackgroundColor: '#0f766e',
                            pointRadius: 3,
                            borderWidth: 2,
                            tension: 0.35,
                            fill: true,
                            order: 1,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    animation: { duration: 450 },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                padding: 14,
                                font: { size: 11, family: 'IBM Plex Sans' },
                                color: '#475569',
                            },
                        },
                        tooltip: {
                            callbacks: {
                                label: function (contexto) {
                                    var valor = numero.format(contexto.parsed.y);
                                    var sufijo = contexto.dataset.yAxisID === 'y1' ? ' %' : ' h';
                                    return ' ' + contexto.dataset.label + ': ' + valor + sufijo;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b', font: { size: 10 } },
                        },
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: 'Horas', color: '#64748b', font: { size: 10 } },
                            grid: { color: 'rgba(148, 163, 184, 0.18)' },
                            ticks: { color: '#64748b', font: { size: 10 } },
                        },
                        y1: {
                            position: 'right',
                            beginAtZero: true,
                            title: { display: true, text: '%', color: '#0f766e', font: { size: 10 } },
                            grid: { drawOnChartArea: false },
                            ticks: {
                                color: '#0f766e',
                                font: { size: 10 },
                                callback: function (valor) { return valor + '%'; },
                            },
                        },
                    },
                },
            });
        });
    </script>
@else
    <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/60 text-center"
         style="height: {{ $altura }}px;">
        <i class="bi bi-bar-chart-line text-2xl text-slate-300"></i>
        <p class="mt-2 text-[12.5px] font-semibold text-slate-500">Sin datos en los últimos 12 meses</p>
        <p class="text-[12px] text-slate-400">Registra horas para ver la evolución.</p>
    </div>
@endif
