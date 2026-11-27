<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as FechaExcel;

/**
 * Lee la planilla de agenda semanal que entrega la DAS y la convierte en
 * bloques de agenda.
 *
 * Formato de la planilla: una fila de encabezado con los días de la semana
 * (Lunes, Martes, ...). Bajo cada día va la actividad de cada cupo y, en la
 * columna de la izquierda, la hora en que empieza ese cupo. Una fila en blanco
 * separa la jornada de la mañana de la de la tarde. La columna de la derecha
 * del último día puede traer una nota para ese cupo.
 *
 * Los cupos seguidos de la misma actividad forman un bloque: empieza en el
 * primer cupo, termina donde empieza el siguiente cupo de otra actividad y
 * tiene tantos cupos como filas.
 */
class PlantillaAgendaDas
{
    /** Fin de la jornada de la mañana y de la tarde (minutos desde las 00:00). */
    private const FIN_MANANA = 13 * 60;
    private const FIN_TARDE = 17 * 60;

    /** Duración que se asume para un cupo suelto después de las 17:00. */
    private const DURACION_POR_DEFECTO = 30;

    private const DIAS = [
        'lunes' => 1, 'martes' => 2, 'miercoles' => 3, 'jueves' => 4,
        'viernes' => 5, 'sabado' => 6, 'domingo' => 7,
    ];

    /**
     * @return array{bloques: array<int, array>, actividades: array<string, string>}
     *         bloques: dia_semana, hora_inicio, hora_fin (H:i), clave, cupos, observacion
     *         actividades: clave normalizada => nombre a mostrar
     */
    public function leer(string $ruta): array
    {
        $matriz = IOFactory::load($ruta)->getActiveSheet()->toArray(null, true, false, false);

        return $this->desdeMatriz($matriz);
    }

    /** @param array<int, array<int, mixed>> $matriz filas y columnas desde 0 */
    public function desdeMatriz(array $matriz): array
    {
        [$filaEncabezado, $columnasDia] = $this->encabezado($matriz);

        if ($filaEncabezado === null) {
            throw new \InvalidArgumentException(
                'No se encontró la fila con los días de la semana (Lunes, Martes, ...). Revisa que sea la planilla de agenda de la DAS.'
            );
        }

        $columnasHora = array_map(fn ($col) => $col - 1, array_keys($columnasDia));

        // 1) Cupos por día: hora, actividad, nota y número de fila
        $cuposPorDia = [];
        $nombres = [];

        foreach ($columnasDia as $col => $dia) {
            for ($fila = $filaEncabezado + 1; $fila < count($matriz); $fila++) {
                $texto = $this->texto($matriz[$fila][$col] ?? null);
                $minutos = $col > 0 ? $this->minutos($matriz[$fila][$col - 1] ?? null) : null;

                if ($texto === '' || $minutos === null) {
                    continue;
                }

                $nota = '';
                $derecha = $col + 1;
                if (!in_array($derecha, $columnasHora, true) && !isset($columnasDia[$derecha])) {
                    $nota = $this->texto($matriz[$fila][$derecha] ?? null);
                    $nota = trim($nota, " ()\t");
                }

                $clave = $this->normalizar($texto);
                $nombres[$clave][] = $texto;
                $cuposPorDia[$dia][] = ['fila' => $fila, 'min' => $minutos, 'clave' => $clave, 'nota' => $nota];
            }
        }

        if ($cuposPorDia === []) {
            throw new \InvalidArgumentException('La planilla no tiene cupos con hora y actividad.');
        }

        // 2) Unifica nombres casi iguales (errores de tipeo como "Ingresor")
        $equivalente = $this->unificar($nombres);

        $actividades = [];
        foreach ($nombres as $clave => $variantes) {
            $destino = $equivalente[$clave];
            if (!isset($actividades[$destino])) {
                $actividades[$destino] = $this->nombreVisible(array_merge(...array_map(
                    fn ($k) => $nombres[$k],
                    array_keys(array_filter($equivalente, fn ($d) => $d === $destino))
                )));
            }
        }

        // 3) Arma los bloques de cada día
        $bloques = [];

        foreach ($cuposPorDia as $dia => $cupos) {
            usort($cupos, fn ($a, $b) => $a['fila'] <=> $b['fila']);

            foreach ($this->jornadas($cupos) as $jornada) {
                $grupos = [];

                foreach ($jornada as $cupo) {
                    $clave = $equivalente[$cupo['clave']];
                    $ultimo = array_key_last($grupos);

                    if ($ultimo !== null && $grupos[$ultimo]['clave'] === $clave) {
                        $grupos[$ultimo]['inicios'][] = $cupo['min'];
                        if ($cupo['nota'] !== '') {
                            $grupos[$ultimo]['notas'][] = $cupo['nota'];
                        }
                        continue;
                    }

                    $grupos[] = [
                        'clave' => $clave,
                        'inicios' => [$cupo['min']],
                        'notas' => $cupo['nota'] !== '' ? [$cupo['nota']] : [],
                    ];
                }

                foreach ($grupos as $i => $grupo) {
                    $inicio = $grupo['inicios'][0];
                    $fin = isset($grupos[$i + 1])
                        ? $grupos[$i + 1]['inicios'][0]
                        : $this->finDeJornada($grupo['inicios']);

                    if ($fin <= $inicio) {
                        throw new \InvalidArgumentException(
                            'Las horas de ' . $actividades[$grupo['clave']] . ' (' . $this->hora($inicio)
                            . ') no van en orden. Revisa la columna del día.'
                        );
                    }

                    $bloques[] = [
                        'dia_semana' => $dia,
                        'hora_inicio' => $this->hora($inicio),
                        'hora_fin' => $this->hora($fin),
                        'clave' => $grupo['clave'],
                        'cupos' => count($grupo['inicios']),
                        'observacion' => $grupo['notas'] !== []
                            ? mb_substr(implode(' ', array_unique($grupo['notas'])), 0, 255)
                            : null,
                    ];
                }
            }
        }

        usort($bloques, fn ($a, $b) => [$a['dia_semana'], $a['hora_inicio']] <=> [$b['dia_semana'], $b['hora_inicio']]);

        return ['bloques' => $bloques, 'actividades' => $actividades];
    }

    /** Clave para comparar nombres sin mayúsculas, tildes ni signos. */
    public function normalizar(string $valor): string
    {
        $valor = mb_strtolower(trim($valor));
        $valor = strtr($valor, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        ]);
        $valor = preg_replace('/[^a-z0-9]+/', '_', $valor);

        return trim((string) $valor, '_');
    }

    /** Busca la fila con al menos dos días de la semana. */
    private function encabezado(array $matriz): array
    {
        foreach (array_slice($matriz, 0, 15, true) as $fila => $celdas) {
            $columnas = [];

            foreach ((array) $celdas as $col => $valor) {
                $clave = $this->normalizar($this->texto($valor));
                if (isset(self::DIAS[$clave])) {
                    $columnas[$col] = self::DIAS[$clave];
                }
            }

            if (count($columnas) >= 2) {
                return [$fila, $columnas];
            }
        }

        return [null, []];
    }

    /** Separa los cupos en jornadas: una fila en blanco corta la jornada. */
    private function jornadas(array $cupos): array
    {
        $jornadas = [];
        $actual = [];
        $filaAnterior = null;

        foreach ($cupos as $cupo) {
            if ($filaAnterior !== null && $cupo['fila'] !== $filaAnterior + 1) {
                $jornadas[] = $actual;
                $actual = [];
            }
            $actual[] = $cupo;
            $filaAnterior = $cupo['fila'];
        }

        if ($actual !== []) {
            $jornadas[] = $actual;
        }

        return $jornadas;
    }

    /**
     * Término del último bloque de una jornada: se repite el intervalo entre
     * sus cupos, sin pasar del fin de la mañana (13:00) o de la tarde (17:00).
     * Un cupo suelto llega hasta ese fin de jornada.
     */
    private function finDeJornada(array $inicios): int
    {
        $ultimo = end($inicios);
        $limite = $ultimo < self::FIN_MANANA ? self::FIN_MANANA
            : ($ultimo < self::FIN_TARDE ? self::FIN_TARDE : null);

        if (count($inicios) >= 2) {
            $intervalo = $ultimo - $inicios[count($inicios) - 2];
            $fin = $ultimo + max($intervalo, 5);

            return $limite !== null ? min($fin, $limite) : $fin;
        }

        return $limite ?? $ultimo + self::DURACION_POR_DEFECTO;
    }

    /**
     * Agrupa claves que difieren en una o dos letras (errores de tipeo).
     * Se queda con la más usada.
     *
     * @return array<string, string> clave => clave elegida
     */
    private function unificar(array $nombres): array
    {
        $claves = array_keys($nombres);
        usort($claves, fn ($a, $b) => count($nombres[$b]) <=> count($nombres[$a]) ?: strcmp($a, $b));

        $equivalente = [];
        foreach ($claves as $clave) {
            $equivalente[$clave] = $clave;

            foreach ($claves as $elegida) {
                if ($elegida === $clave) {
                    break;
                }
                if ($equivalente[$elegida] === $elegida
                    && strlen($clave) >= 8 && strlen($elegida) >= 8
                    && levenshtein($clave, $elegida) <= 2) {
                    $equivalente[$clave] = $elegida;
                    break;
                }
            }
        }

        return $equivalente;
    }

    /** La forma escrita más común; si viene toda en minúsculas, con mayúscula inicial. */
    private function nombreVisible(array $variantes): string
    {
        $limpias = array_map(fn ($v) => preg_replace('/\s+/', ' ', trim($v)), $variantes);
        $conteo = array_count_values($limpias);
        arsort($conteo);
        $nombre = (string) array_key_first($conteo);

        if ($nombre === mb_strtolower($nombre)) {
            $nombre = mb_strtoupper(mb_substr($nombre, 0, 1)) . mb_substr($nombre, 1);
        }

        return mb_substr($nombre, 0, 150);
    }

    private function texto(mixed $valor): string
    {
        if ($valor === null || is_bool($valor)) {
            return '';
        }

        return is_string($valor) ? trim($valor) : (is_numeric($valor) ? '' : trim((string) $valor));
    }

    /** Minutos desde las 00:00 a partir de una hora de Excel o un texto "08:20". */
    private function minutos(mixed $valor): ?int
    {
        if ($valor instanceof \DateTimeInterface) {
            return (int) $valor->format('G') * 60 + (int) $valor->format('i');
        }

        if (is_numeric($valor)) {
            $numero = (float) $valor;
            if ($numero >= 0 && $numero < 1) {
                return (int) round($numero * 1440);
            }
            if ($numero >= 1 && $numero < 2958466) { // fecha con hora
                $fecha = FechaExcel::excelToDateTimeObject($numero);

                return (int) $fecha->format('G') * 60 + (int) $fecha->format('i');
            }

            return null;
        }

        if (is_string($valor) && preg_match('/^\s*(\d{1,2})[:.](\d{2})/', $valor, $m)) {
            $h = (int) $m[1];
            $min = (int) $m[2];

            return $h < 24 && $min < 60 ? $h * 60 + $min : null;
        }

        return null;
    }

    private function hora(int $minutos): string
    {
        return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
    }
}
