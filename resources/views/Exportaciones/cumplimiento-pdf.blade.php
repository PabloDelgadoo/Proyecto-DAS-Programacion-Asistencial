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
    <p class="subtitulo">Estado de cumplimiento de consultas</p>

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
                <th>Consulta</th>
                <th>Usuario</th>
                <th>Establecimiento</th>
                <th>Meta mensual</th>
                <th>Realizadas</th>
                <th>Cumplimiento</th>
            </tr>
        </thead>
        <tbody>
           @forelse ($asignaciones as $asignacion)
                @php
                    $meta = (float) ($asignacion->meta_mensual ?? 0);
                    $realizadas = (float) ($asignacion->realizadas ?? 0);
                    $porcentaje = $meta > 0
                        ? round(($realizadas / $meta) * 100, 1)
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
                    <td>{{ number_format($meta, 1, ',', '.') }}</td>
                    <td>{{ number_format($realizadas, 1, ',', '.') }}</td>
                    <td>{{ number_format($porcentaje, 1, ',', '.') }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="vacio">
                        No existen consultas para los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
