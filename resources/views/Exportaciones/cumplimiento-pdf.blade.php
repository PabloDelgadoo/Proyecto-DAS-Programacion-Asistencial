<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Cumplimiento DAS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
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
            padding: 7px;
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
    </style>
</head>
<body>
    <h1>Reporte de Cumplimiento DAS</h1>
    <p class="subtitulo">Programación vs. ejecución de horas por profesional</p>

    <p>
        <strong>Fecha de generación:</strong>
        {{ now()->format('d/m/Y H:i') }}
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
                <th>Tarea</th>
                <th>Usuario</th>
                <th>Establecimiento</th>
                <th>Horas programadas</th>
                <th>Horas ejecutadas</th>
                <th>Brecha (hrs)</th>
                <th>Cumplimiento</th>
            </tr>
        </thead>
        <tbody>
           @forelse ($asignaciones as $asignacion)
                @php
                    $programadas = (float) ($asignacion->horas_programadas ?? 0);
                    $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);
                    $brecha = $ejecutadas - $programadas;
                    $porcentaje = $programadas > 0
                        ? round(($ejecutadas / $programadas) * 100, 1)
                        : 0;
                @endphp

                <tr>
                    <td>{{ $asignacion->nombre }}</td>
                    <td>
                        {{ trim(($asignacion->usuario?->nombre ?? '') . ' ' . ($asignacion->usuario?->apellido ?? '')) ?: ($asignacion->usuario?->usuario ?? 'Sin usuario') }}
                    </td>
                    <td>
                        {{ $asignacion->usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento' }}
                    </td>
                    <td>{{ number_format($programadas, 1, ',', '.') }}</td>
                    <td>{{ number_format($ejecutadas, 1, ',', '.') }}</td>
                    <td>{{ number_format($brecha, 1, ',', '.') }}</td>
                    <td>{{ number_format($porcentaje, 1, ',', '.') }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="vacio">
                        No existen registros para los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
