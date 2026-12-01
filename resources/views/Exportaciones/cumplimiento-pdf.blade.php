<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Cumplimiento DAS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #176b87;
            margin-bottom: 5px;
        }

        .subtitulo {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #d5e2e8;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #dff3fa;
            color: #174b60;
        }

        tr:nth-child(even) {
            background-color: #f5fafc;
        }

        .vacio {
            text-align: center;
            padding: 15px;
        }

        .estado {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8.5px;
            font-weight: bold;
            white-space: nowrap;
        }

        .estado-adecuado {
            background-color: #e4f5eb;
            color: #187545;
        }

        .estado-seguimiento {
            background-color: #fff4dc;
            color: #946200;
        }

        .estado-critico {
            background-color: #fdecec;
            color: #b42318;
        }
    </style>
</head>
<body>
    <h1>Reporte de Cumplimiento DAS</h1>
    <p class="subtitulo">Programación vs. ejecución de horas por profesional</p>

    <p>
        <strong>Fecha de generación:</strong>
        {{ now('America/Santiago')->format('d/m/Y H:i') }}
    </p>

    <p>
        <strong>Filtros aplicados:</strong>
        Establecimiento: {{ $filtros['establecimiento'] ?? 'Todos' }} |
        Mes: {{ $filtros['mes'] ?? 'Todos' }} |
        Año: {{ $filtros['anio'] ?? 'Todos' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Usuario</th>
                <th>RUT</th>
                <th>Establecimiento</th>
                <th>Tarea</th>
                <th>Período</th>
                <th>Horas programadas</th>
                <th>Horas ejecutadas</th>
                <th>Estado</th>
                <th>Brecha (programadas − ejecutadas)</th>
                <th>Cumplimiento</th>
            </tr>
        </thead>
        <tbody>
           @forelse ($asignaciones as $asignacion)
                @php
                    $programadas = (float) ($asignacion->horas_programadas ?? 0);
                    $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);
                    $brecha = $programadas - $ejecutadas;
                    $porcentaje = $programadas > 0
                        ? round(($ejecutadas / $programadas) * 100, 1)
                        : 0;

                    if ($porcentaje >= $umbralVerde) {
                        $estadoTexto = 'Adecuado';
                        $estadoClase = 'estado-adecuado';
                    } elseif ($porcentaje >= $umbralAmarillo) {
                        $estadoTexto = 'En seguimiento';
                        $estadoClase = 'estado-seguimiento';
                    } else {
                        $estadoTexto = 'Crítico';
                        $estadoClase = 'estado-critico';
                    }
                @endphp

                <tr>
                    <td>
                        {{ trim(($asignacion->usuario?->nombre ?? '') . ' ' . ($asignacion->usuario?->apellido ?? '')) ?: ($asignacion->usuario?->usuario ?? 'Sin usuario') }}
                    </td>
                    <td>{{ $asignacion->usuario?->rut ?? '' }}</td>
                    <td>
                        {{ $asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                    </td>
                    <td>{{ $asignacion->actividad?->nombre ?? 'Sin actividad' }}</td>
                    <td>{{ sprintf('%02d', $asignacion->mes) }}/{{ $asignacion->anio }}</td>
                    <td>{{ number_format($programadas, 1, ',', '.') }}</td>
                    <td>{{ number_format($ejecutadas, 1, ',', '.') }}</td>
                    <td>
                        <span class="estado {{ $estadoClase }}">{{ $estadoTexto }}</span>
                    </td>
                    <td>{{ number_format($brecha, 1, ',', '.') }}</td>
                    <td>{{ number_format($porcentaje, 1, ',', '.') }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="vacio">
                        No existen registros para los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
