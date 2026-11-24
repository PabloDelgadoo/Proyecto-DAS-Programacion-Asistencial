<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\Bitacora;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AgendaController extends Controller
{
    private const MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    private const COLUMNAS_CSV = [
        'rut', 'profesional', 'actividad', 'tipo_actividad',
        'dia_semana', 'hora_inicio', 'hora_fin', 'cupos', 'mes', 'anio', 'fecha',
    ];

    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar agendas.'
        );
    }

    public function index(Request $request)
    {
        $this->soloAdministrador();

        [$anio, $mes] = $this->periodo($request);
        $usuarioId = $this->enteroPositivo($request->query('usuario_id'));

        $agendas = Agenda::with([
            'usuario.establecimientoAsignado',
            'actividad.tipoActividad',
        ])
            ->delPeriodo($anio, $mes)
            ->when($usuarioId, fn ($query) => $query->where('usuario_id', $usuarioId))
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->orderBy('usuario_id')
            ->get();

        $usuarios = Usuario::with('establecimientoAsignado')
            ->where('rol', 'Usuario')
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        $tiposActividad = TipoActividad::with([
            'actividades' => fn ($query) => $query->activas()
                ->with('establecimiento')
                ->orderBy('nombre'),
        ])
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $resumen = $agendas
            ->groupBy('usuario_id')
            ->map(function ($bloques) {
                $usuario = $bloques->first()->usuario;

                return (object) [
                    'usuario' => $usuario,
                    'bloques' => $bloques->count(),
                    'horas_semana' => $this->horasSemanales($bloques),
                    'horas_mes' => round($bloques->sum(fn (Agenda $bloque) => $bloque->horasDelMes()), 2),
                    'cupos_mes' => $bloques->sum(
                        fn (Agenda $bloque) => $bloque->cupos * count($bloque->ocurrenciasEnMes())
                    ),
                    'contrato' => $usuario?->horas_semana,
                ];
            })
            ->sortBy(fn ($fila) => mb_strtolower(
                trim(($fila->usuario?->apellido ?? '') . ' ' . ($fila->usuario?->nombre ?? ''))
            ))
            ->values();

        $totales = [
            'profesionales' => $resumen->count(),
            'bloques' => $agendas->count(),
            'horas_semana' => round($resumen->sum('horas_semana'), 2),
            'horas_mes' => round($resumen->sum('horas_mes'), 2),
            'cupos_mes' => (int) $resumen->sum('cupos_mes'),
        ];

        $hayFiltros = $usuarioId !== null;

        // Bloques por profesional y período, para avisar al armar una agenda nueva
        // cuando el profesional ya tiene días cargados en ese mes.
        $conteosAgenda = Agenda::selectRaw('usuario_id, anio, mes, count(*) as total')
            ->groupBy('usuario_id', 'anio', 'mes')
            ->get()
            ->mapWithKeys(fn ($fila) => [
                $fila->usuario_id . '-' . $fila->anio . '-' . $fila->mes => (int) $fila->total,
            ])
            ->all();

        return view('agendas', compact(
            'agendas',
            'usuarios',
            'tiposActividad',
            'resumen',
            'totales',
            'anio',
            'mes',
            'usuarioId',
            'hayFiltros',
            'conteosAgenda'
        ));
    }

    public function store(Request $request)
    {
        $this->soloAdministrador();

        if ($request->has('fechas')) {
            return $this->storePorFecha($request);
        }

        $datos = $this->validar($request);
        $dias = $datos['dias'];
        $horarios = $datos['horario'];
        unset($datos['dias'], $datos['horario']);

        // Todo o nada: si un día se superpone, no se crea ninguno.
        DB::transaction(function () use ($datos, $dias, $horarios) {
            foreach ($dias as $dia) {
                $horario = $horarios[$dia] ?? null;

                if ($horario === null) {
                    throw ValidationException::withMessages([
                        'dias' => 'Falta el horario de uno de los días seleccionados.',
                    ]);
                }

                $horaInicio = $this->normalizarHora($horario['hora_inicio']);
                $horaFin = $this->normalizarHora($horario['hora_fin']);

                if ($horaFin <= $horaInicio) {
                    throw ValidationException::withMessages([
                        'horario.' . $dia . '.hora_fin' => 'La hora de término del '
                            . mb_strtolower(Agenda::DIAS[$dia]) . ' debe ser posterior a la de inicio.',
                    ]);
                }

                $bloque = array_merge($datos, [
                    'actividad_id' => (int) $horario['actividad_id'],
                    'dia_semana' => (int) $dia,
                    'hora_inicio' => $horaInicio,
                    'hora_fin' => $horaFin,
                    'cupos' => (int) $horario['cupos'],
                ]);

                $this->verificarSolape($bloque, null, 'dias');

                Agenda::create($bloque);
            }
        });

        return $this->respuestaCreacion(count($dias));
    }

    /** Crea un bloque por cada fecha marcada en el calendario del mes. */
    private function storePorFecha(Request $request)
    {
        $datos = $this->validarFechas($request);
        $base = [
            'usuario_id' => $datos['usuario_id'],
            'anio' => $datos['anio'],
            'mes' => $datos['mes'],
        ];

        // Todo o nada: si una fecha se superpone, no se crea ninguna.
        DB::transaction(function () use ($base, $datos) {
            foreach ($datos['bloques'] as $bloque) {
                $registro = array_merge($base, $bloque);

                $this->verificarSolape($registro, null, 'fechas');

                Agenda::create($registro);
            }
        });

        $cantidad = count($datos['bloques']);

        return $this->respuestaCreacion($cantidad);
    }

    private function mensajeCreacion(int $cantidad): string
    {
        return $cantidad === 1
            ? 'Bloque de agenda creado correctamente.'
            : "Se crearon {$cantidad} bloques de agenda correctamente.";
    }

    private function respuestaCreacion(int $cantidad)
    {
        return redirect()
            ->back()
            ->with('success', $this->mensajeCreacion($cantidad));
    }

    /** Reemplaza la agenda completa del profesional en el período. */
    public function updateProfesional(Request $request, Usuario $usuario)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'anio' => 'required|integer|min:2020|max:2100',
            'mes' => 'required|integer|between:1,12',
            'bloques' => 'required|array|min:1',
            'bloques.*.id' => 'nullable|integer',
            'bloques.*.fecha' => 'nullable|date_format:Y-m-d',
            'bloques.*.dia_semana' => 'required|integer|between:1,7',
            'bloques.*.actividad_id' => 'required|integer|exists:actividades,id',
            'bloques.*.hora_inicio' => 'required|date_format:H:i',
            'bloques.*.hora_fin' => 'required|date_format:H:i',
            'bloques.*.cupos' => 'required|integer|min:1|max:999',
        ], [
            'bloques.required' => 'La agenda debe tener al menos un día.',
            'bloques.min' => 'La agenda debe tener al menos un día.',
            'bloques.*.dia_semana.between' => 'Selecciona un día de la semana válido.',
            'bloques.*.cupos.min' => 'Cada bloque debe tener al menos un cupo.',
        ], [
            'anio' => 'año',
            'bloques' => 'días de la agenda',
            'bloques.*.dia_semana' => 'día de la semana',
            'bloques.*.actividad_id' => 'actividad',
            'bloques.*.hora_inicio' => 'hora de inicio',
            'bloques.*.hora_fin' => 'hora de término',
            'bloques.*.cupos' => 'cupos',
        ]);

        $bloques = [];

        foreach ($datos['bloques'] as $indice => $bloque) {
            $inicio = $this->normalizarHora($bloque['hora_inicio']);
            $fin = $this->normalizarHora($bloque['hora_fin']);
            $fecha = filled($bloque['fecha'] ?? null) ? (string) $bloque['fecha'] : null;
            $dia = (int) $bloque['dia_semana'];

            if ($fecha !== null) {
                $diaFecha = Carbon::createFromFormat('Y-m-d', $fecha);

                if ($diaFecha->format('Y-m-d') !== $fecha
                    || (int) $diaFecha->year !== (int) $datos['anio']
                    || (int) $diaFecha->month !== (int) $datos['mes']) {
                    throw ValidationException::withMessages([
                        'bloques.' . $indice . '.fecha' => 'La fecha del bloque no pertenece al período.',
                    ]);
                }

                $dia = (int) $diaFecha->isoWeekday();
            }

            if ($fin <= $inicio) {
                throw ValidationException::withMessages([
                    'bloques.' . $indice . '.hora_fin' => 'La hora de término del '
                        . mb_strtolower(Agenda::DIAS[$dia]) . ' debe ser posterior a la de inicio.',
                ]);
            }

            $bloques[$indice] = [
                'id' => filled($bloque['id'] ?? null) ? (int) $bloque['id'] : null,
                'fecha' => $fecha,
                'dia_semana' => $dia,
                'actividad_id' => (int) $bloque['actividad_id'],
                'hora_inicio' => $inicio,
                'hora_fin' => $fin,
                'cupos' => (int) $bloque['cupos'],
            ];
        }

        // El formulario envía la agenda completa: los solapes se revisan dentro del conjunto.
        foreach ($bloques as $indice => $bloque) {
            foreach ($bloques as $otroIndice => $otro) {
                if ($otroIndice <= $indice || ! $this->mismoDia($bloque, $otro)) {
                    continue;
                }

                if ($bloque['hora_inicio'] < $otro['hora_fin'] && $bloque['hora_fin'] > $otro['hora_inicio']) {
                    throw ValidationException::withMessages([
                        'bloques.' . $indice . '.hora_fin' => 'Hay dos bloques del '
                            . $this->referenciaDia($bloque)
                            . ' que se superponen en el horario.',
                    ]);
                }
            }
        }

        $activas = Actividad::whereIn('id', array_column($bloques, 'actividad_id'))
            ->pluck('activo', 'id');

        foreach ($bloques as $indice => $bloque) {
            if (!($activas[$bloque['actividad_id']] ?? false)) {
                throw ValidationException::withMessages([
                    'bloques.' . $indice . '.actividad_id' => 'La actividad seleccionada está inactiva.',
                ]);
            }
        }

        DB::transaction(function () use ($usuario, $datos, $bloques) {
            $existentes = Agenda::where('usuario_id', $usuario->id)
                ->where('anio', (int) $datos['anio'])
                ->where('mes', (int) $datos['mes'])
                ->get()
                ->keyBy('id');

            $conservados = [];

            foreach ($bloques as $bloque) {
                $base = [
                    'usuario_id' => $usuario->id,
                    'anio' => (int) $datos['anio'],
                    'mes' => (int) $datos['mes'],
                    'actividad_id' => $bloque['actividad_id'],
                    'fecha' => $bloque['fecha'],
                    'dia_semana' => $bloque['dia_semana'],
                    'hora_inicio' => $bloque['hora_inicio'],
                    'hora_fin' => $bloque['hora_fin'],
                    'cupos' => $bloque['cupos'],
                ];

                if ($bloque['id'] !== null && $existentes->has($bloque['id'])) {
                    $existentes[$bloque['id']]->update($base);
                    $conservados[] = $bloque['id'];
                } else {
                    $conservados[] = Agenda::create($base)->id;
                }
            }

            $sobrantes = Agenda::where('usuario_id', $usuario->id)
                ->where('anio', (int) $datos['anio'])
                ->where('mes', (int) $datos['mes'])
                ->whereNotIn('id', $conservados)
                ->get();

            foreach ($sobrantes as $bloque) {
                $bloque->delete();
            }
        });

        $cantidad = count($bloques);

        return redirect()
            ->back()
            ->with('success', 'Agenda de ' . trim(($usuario->apellido ?? '') . ' ' . ($usuario->nombre ?? ''))
                . ' actualizada: ' . $cantidad . ($cantidad === 1 ? ' bloque.' : ' bloques.'));
    }

    public function destroy(Agenda $agenda)
    {
        $this->soloAdministrador();

        $agenda->delete();

        return redirect()
            ->back()
            ->with('success', 'Bloque de agenda eliminado correctamente.');
    }

    /** Descarga la agenda del período filtrado en CSV. */
    public function exportar(Request $request)
    {
        $this->soloAdministrador();

        [$anio, $mes] = $this->periodo($request);
        $usuarioId = $this->enteroPositivo($request->query('usuario_id'));

        $agendas = Agenda::with(['usuario', 'actividad.tipoActividad'])
            ->delPeriodo($anio, $mes)
            ->when($usuarioId, fn ($query) => $query->where('usuario_id', $usuarioId))
            ->orderBy('usuario_id')
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        Bitacora::registrar(
            'Exportación',
            'Agendas',
            'Descargó la agenda de ' . self::MESES[$mes] . ' ' . $anio
                . ($agendas->count() === 1 ? ' (1 bloque)' : ' (' . $agendas->count() . ' bloques)')
        );

        return response()->streamDownload(function () use ($agendas) {
            $salida = fopen('php://output', 'w');

            // BOM para que Excel reconozca el UTF-8.
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, self::COLUMNAS_CSV, ';');

            foreach ($agendas as $agenda) {
                fputcsv($salida, [
                    $agenda->usuario?->rut,
                    trim(($agenda->usuario?->apellido ?? '') . ' ' . ($agenda->usuario?->nombre ?? '')),
                    $agenda->actividad?->nombre,
                    $agenda->actividad?->tipoActividad?->nombre,
                    $agenda->nombreDia(),
                    substr((string) $agenda->hora_inicio, 0, 5),
                    substr((string) $agenda->hora_fin, 0, 5),
                    $agenda->cupos,
                    $agenda->mes,
                    $agenda->anio,
                    $agenda->fecha?->format('Y-m-d'),
                ], ';');
            }

            fclose($salida);
        }, 'agendas-' . $anio . '-' . str_pad((string) $mes, 2, '0', STR_PAD_LEFT) . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Plantilla CSV con las columnas aceptadas por la importación. */
    public function plantilla()
    {
        $this->soloAdministrador();

        return response()->streamDownload(function () {
            $salida = fopen('php://output', 'w');

            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, self::COLUMNAS_CSV, ';');

            fclose($salida);
        }, 'plantilla-agendas.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Importa bloques desde CSV o XLSX; omite los que ya existen. */
    public function importar(Request $request)
    {
        $this->soloAdministrador();

        $request->validate([
            'archivo' => 'required|file|max:4096',
        ], [
            'archivo.required' => 'Debes seleccionar un archivo.',
            'archivo.file' => 'El archivo no es válido.',
            'archivo.max' => 'El archivo no puede superar los 4 MB.',
        ]);

        $archivo = $request->file('archivo');
        $extension = strtolower((string) $archivo->getClientOriginalExtension());

        if (!in_array($extension, ['csv', 'txt', 'xlsx'], true)) {
            return back()->with('error', 'Formato no admitido. Usa un archivo CSV o XLSX.');
        }

        try {
            $filas = $this->leerFilasAgenda($archivo->getRealPath(), $extension);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'No se pudo leer el archivo. Revisa que el formato sea CSV o XLSX.');
        }

        if ($filas === []) {
            return back()->with('error', 'El archivo no contiene filas para importar.');
        }

        if (count($filas) > 2000) {
            return back()->with('error', 'El archivo supera el máximo de 2000 filas por importación.');
        }

        $faltantes = array_diff(
            ['rut', 'actividad', 'dia_semana', 'hora_inicio', 'hora_fin', 'mes', 'anio'],
            array_keys($filas[0])
        );

        if ($faltantes !== []) {
            return back()->with(
                'error',
                'Faltan columnas obligatorias: ' . implode(', ', $faltantes) . '. Descarga la plantilla para ver el formato.'
            );
        }

        $usuariosPorRut = Usuario::query()
            ->get(['id', 'rut', 'email'])
            ->mapWithKeys(fn ($usuario) => [
                $this->claveRut($usuario->rut) => (int) $usuario->id,
            ]);

        $usuariosPorEmail = Usuario::query()
            ->get(['id', 'email'])
            ->filter(fn ($usuario) => filled($usuario->email))
            ->mapWithKeys(fn ($usuario) => [
                mb_strtolower(trim((string) $usuario->email)) => (int) $usuario->id,
            ]);

        $actividades = Actividad::with('tipoActividad')
            ->where('activo', true)
            ->get();

        $actividadesPorNombre = $actividades->groupBy(
            fn ($actividad) => $this->normalizarClave((string) $actividad->nombre)
        );

        $creados = 0;
        $omitidos = 0;
        $errores = [];

        DB::beginTransaction();

        try {
            foreach ($filas as $fila) {
                $linea = $fila['_linea'];
                $problemas = [];

                $usuarioId = $this->resolverUsuario($fila, $usuariosPorRut, $usuariosPorEmail);

                if ($usuarioId === null) {
                    $problemas[] = 'el RUT no coincide con ningún profesional';
                }

                $actividad = $this->resolverActividad($fila, $actividadesPorNombre);

                if ($actividad === null) {
                    $problemas[] = 'la actividad no existe, está inactiva o es ambigua (agrega tipo_actividad)';
                }

                $fecha = $this->parsearFecha((string) ($fila['fecha'] ?? ''));

                if (trim((string) ($fila['fecha'] ?? '')) !== '' && $fecha === null) {
                    $problemas[] = 'la fecha debe tener formato AAAA-MM-DD';
                }

                // Con fecha puntual el día de la semana se deduce de la fecha.
                $dia = $fecha !== null
                    ? (int) Carbon::createFromFormat('Y-m-d', $fecha)->isoWeekday()
                    : $this->parsearDia($fila['dia_semana'] ?? '');

                if ($dia === null) {
                    $problemas[] = 'el día de la semana no es válido';
                }

                $mes = $this->parsearMes($fila['mes'] ?? '');

                if ($mes === null) {
                    $problemas[] = 'el mes no es válido';
                }

                $anio = (int) trim((string) ($fila['anio'] ?? ''));

                if ($anio < 2020 || $anio > 2100) {
                    $problemas[] = 'el año debe estar entre 2020 y 2100';
                }

                if ($fecha !== null) {
                    $diaFecha = Carbon::createFromFormat('Y-m-d', $fecha);

                    if ((int) $diaFecha->year !== $anio || (int) $diaFecha->month !== ($mes ?? 0)) {
                        $problemas[] = 'la fecha no pertenece al mes y año indicados';
                    }
                }

                $horaInicio = $this->parsearHora($fila['hora_inicio'] ?? '');
                $horaFin = $this->parsearHora($fila['hora_fin'] ?? '');

                if ($horaInicio === null || $horaFin === null) {
                    $problemas[] = 'las horas deben tener formato HH:MM';
                } elseif ($horaFin <= $horaInicio) {
                    $problemas[] = 'la hora de término debe ser posterior a la de inicio';
                }

                $cupos = (int) trim((string) ($fila['cupos'] ?? '1'));

                if ($cupos < 1 || $cupos > 999) {
                    $problemas[] = 'los cupos deben estar entre 1 y 999';
                }

                if ($problemas !== []) {
                    $errores[] = 'Línea ' . $linea . ': ' . implode('; ', $problemas) . '.';
                    continue;
                }

                $datos = [
                    'usuario_id' => $usuarioId,
                    'actividad_id' => $actividad->id,
                    'anio' => $anio,
                    'mes' => $mes,
                    'fecha' => $fecha,
                    'dia_semana' => $dia,
                    'hora_inicio' => $horaInicio . ':00',
                    'hora_fin' => $horaFin . ':00',
                    'cupos' => $cupos,
                ];

                $existente = Agenda::where('usuario_id', $usuarioId)
                    ->where('anio', $anio)
                    ->where('mes', $mes)
                    ->when(
                        $fecha !== null,
                        fn ($query) => $query->where('fecha', $fecha),
                        fn ($query) => $query->whereNull('fecha')->where('dia_semana', $dia)
                    )
                    ->where('hora_inicio', $datos['hora_inicio'])
                    ->exists();

                if ($existente) {
                    $omitidos++;
                    continue;
                }

                $choque = Agenda::where('usuario_id', $usuarioId)
                    ->where('anio', $anio)
                    ->where('mes', $mes)
                    ->where(function ($consulta) use ($fecha, $dia) {
                        if ($fecha === null) {
                            $consulta->where('dia_semana', $dia);

                            return;
                        }

                        $consulta->where(function ($semanal) use ($dia) {
                            $semanal->whereNull('fecha')->where('dia_semana', $dia);
                        })->orWhere('fecha', $fecha);
                    })
                    ->where('hora_inicio', '<', $datos['hora_fin'])
                    ->where('hora_fin', '>', $datos['hora_inicio'])
                    ->first();

                if ($choque) {
                    $referencia = $choque->esFechaUnica()
                        ? mb_strtolower($choque->etiquetaDia())
                        : mb_strtolower($choque->nombreDia());

                    $errores[] = 'Línea ' . $linea . ': el bloque se superpone con '
                        . $referencia
                        . ' de ' . substr((string) $choque->hora_inicio, 0, 5)
                        . ' a ' . substr((string) $choque->hora_fin, 0, 5) . ' h.';
                    continue;
                }

                Agenda::create($datos);
                $creados++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->with('error', 'No se pudo completar la importación. No se guardó ningún cambio.');
        }

        Bitacora::registrar(
            'Importación',
            'Agendas',
            "Importó {$creados} bloque(s) de agenda ({$omitidos} omitido(s), " . count($errores) . ' con error)'
        );

        $resumen = "Importación completada: {$creados} creado(s), {$omitidos} omitido(s)";
        $resumen .= $errores === [] ? '.' : ', ' . count($errores) . ' fila(s) con error.';

        $redireccion = back()->with('success', $resumen);

        if ($errores !== []) {
            $redireccion
                ->with('import_errores', array_slice($errores, 0, 100))
                ->with('import_total', count($errores));
        }

        return $redireccion;
    }

    /** Agenda del profesional autenticado, en modo solo lectura. */
    public function miAgenda(Request $request)
    {
        [$anio, $mes] = $this->periodo($request);

        $agendas = Agenda::with(['actividad.tipoActividad'])
            ->delUsuario(Auth::id())
            ->delPeriodo($anio, $mes)
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        $totales = [
            'bloques' => $agendas->count(),
            'horas_semana' => $this->horasSemanales($agendas),
            'horas_mes' => round($agendas->sum(fn (Agenda $bloque) => $bloque->horasDelMes()), 2),
            'cupos_mes' => $agendas->sum(
                fn (Agenda $bloque) => $bloque->cupos * count($bloque->ocurrenciasEnMes())
            ),
        ];

        $porDia = $agendas->groupBy('dia_semana');

        // Calendario del mes: semanas de lunes a domingo con los bloques de cada día.
        $hoy = Carbon::now('America/Santiago')->startOfDay();
        $primero = Carbon::create($anio, $mes, 1, 0, 0, 0, 'America/Santiago');
        $inicio = $primero->copy()->startOfWeek(Carbon::MONDAY);
        $fin = $primero->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $semanas = [];
        for ($fecha = $inicio->copy(); $fecha->lte($fin); $fecha->addDay()) {
            $delMes = $fecha->month === $mes;
            // Bloques semanales del día de la semana, o de una fecha puntual solo en esa fecha
            $bloques = $delMes
                ? $porDia->get($fecha->isoWeekday(), collect())
                    ->filter(fn (Agenda $bloque) => $bloque->fecha === null || $bloque->fecha->isSameDay($fecha))
                    ->values()
                : collect();

            $semanas[$fecha->copy()->startOfWeek(Carbon::MONDAY)->toDateString()][] = [
                'fecha' => $fecha->copy(),
                'del_mes' => $delMes,
                'es_hoy' => $fecha->isSameDay($hoy),
                'fin_de_semana' => $fecha->isoWeekday() >= 6,
                'bloques' => $bloques,
                'horas' => round($bloques->sum(fn (Agenda $bloque) => $bloque->duracionHoras()), 2),
            ];
        }
        $semanas = array_values($semanas);

        $diasConAtencion = collect($semanas)->flatten(1)
            ->filter(fn ($dia) => $dia['del_mes'] && $dia['bloques']->isNotEmpty())
            ->count();

        return view('mi_agenda', compact('agendas', 'porDia', 'totales', 'anio', 'mes', 'semanas', 'diasConAtencion'));
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'usuario_id' => 'required|integer|exists:usuarios,id',
            'anio' => 'required|integer|min:2020|max:2100',
            'mes' => 'required|integer|between:1,12',
            'dias' => 'required|array|min:1',
            'dias.*' => 'integer|between:1,7',
            'horario' => 'required|array',
            'horario.*.actividad_id' => 'required|integer|exists:actividades,id',
            'horario.*.hora_inicio' => 'required|date_format:H:i',
            'horario.*.hora_fin' => 'required|date_format:H:i',
            'horario.*.cupos' => 'required|integer|min:1|max:999',
        ], [
            'dias.required' => 'Selecciona al menos un día de la semana.',
            'dias.min' => 'Selecciona al menos un día de la semana.',
            'dias.*.between' => 'Selecciona días de la semana válidos.',
            'horario.required' => 'Indica el horario de los días seleccionados.',
            'horario.*.actividad_id.required' => 'Selecciona la actividad de cada día.',
            'horario.*.cupos.min' => 'Cada bloque debe tener al menos un cupo.',
        ], [
            'usuario_id' => 'profesional',
            'anio' => 'año',
            'dias' => 'días de la semana',
            'horario' => 'horario',
            'horario.*.actividad_id' => 'actividad',
            'horario.*.hora_inicio' => 'hora de inicio',
            'horario.*.hora_fin' => 'hora de término',
            'horario.*.cupos' => 'cupos',
        ]);

        $datos['dias'] = array_values(array_unique(array_map('intval', $datos['dias'])));

        $activas = Actividad::whereIn(
            'id',
            collect($datos['horario'])->pluck('actividad_id')->map(fn ($id) => (int) $id)->unique()
        )
            ->where('activo', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($datos['horario'] as $dia => $horario) {
            if (!in_array((int) $horario['actividad_id'], $activas, true)) {
                throw ValidationException::withMessages([
                    'horario.' . $dia . '.actividad_id' => 'La actividad del '
                        . mb_strtolower(Agenda::DIAS[(int) $dia] ?? 'día') . ' está inactiva.',
                ]);
            }
        }

        return $datos;
    }

    /**
     * Valida las fechas marcadas en el calendario y arma un bloque por fecha.
     */
    private function validarFechas(Request $request): array
    {
        $datos = $request->validate([
            'usuario_id' => 'required|integer|exists:usuarios,id',
            'anio' => 'required|integer|min:2020|max:2100',
            'mes' => 'required|integer|between:1,12',
            'actividad_id' => 'nullable|integer|exists:actividades,id',
            'fechas' => 'required|array|min:1',
            'fechas.*' => 'date_format:Y-m-d',
            'horario' => 'required|array',
            'horario.*.actividad_id' => 'nullable|integer|exists:actividades,id',
            'horario.*.hora_inicio' => 'required|date_format:H:i',
            'horario.*.hora_fin' => 'required|date_format:H:i',
            'horario.*.cupos' => 'required|integer|min:1|max:999',
        ], [
            'fechas.required' => 'Selecciona al menos una fecha en el calendario.',
            'fechas.min' => 'Selecciona al menos una fecha en el calendario.',
            'fechas.*.date_format' => 'Una de las fechas seleccionadas no es válida.',
            'actividad_id.required' => 'Selecciona la actividad de las fechas marcadas.',
            'actividad_id.exists' => 'La actividad seleccionada no existe.',
            'horario.*.actividad_id.exists' => 'La actividad seleccionada no existe.',
            'horario.*.hora_inicio.required' => 'Indica la hora de inicio de cada fecha.',
            'horario.*.hora_fin.required' => 'Indica la hora de término de cada fecha.',
            'horario.*.cupos.min' => 'Cada fecha debe tener al menos un cupo.',
        ], [
            'usuario_id' => 'profesional',
            'anio' => 'año',
            'actividad_id' => 'actividad',
            'fechas' => 'fechas del calendario',
            'horario' => 'horario',
            'horario.*.actividad_id' => 'actividad',
            'horario.*.hora_inicio' => 'hora de inicio',
            'horario.*.hora_fin' => 'hora de término',
            'horario.*.cupos' => 'cupos',
        ]);

        $anio = (int) $datos['anio'];
        $mes = (int) $datos['mes'];
        $bloques = [];

        foreach (array_values(array_unique($datos['fechas'])) as $fecha) {
            $dia = Carbon::createFromFormat('Y-m-d', $fecha);

            if ($dia->format('Y-m-d') !== $fecha || (int) $dia->year !== $anio || (int) $dia->month !== $mes) {
                throw ValidationException::withMessages([
                    'fechas' => 'La fecha ' . $dia->format('d/m/Y') . ' no pertenece a '
                        . self::MESES[$mes] . ' ' . $anio . '.',
                ]);
            }

            $horario = $datos['horario'][$fecha] ?? null;

            if (! is_array($horario)) {
                throw ValidationException::withMessages([
                    'fechas' => 'Falta el horario del ' . $dia->format('d/m/Y') . '.',
                ]);
            }

            // El asistente puede acumular varias actividades en un mismo envío.
            $actividadId = (int) ($horario['actividad_id'] ?? $datos['actividad_id'] ?? 0);

            if ($actividadId === 0) {
                throw ValidationException::withMessages([
                    'actividad_id' => 'Selecciona la actividad de las fechas marcadas.',
                ]);
            }

            if (! Actividad::whereKey($actividadId)->where('activo', true)->exists()) {
                throw ValidationException::withMessages([
                    'actividad_id' => 'La actividad seleccionada está inactiva.',
                ]);
            }

            $horaInicio = $this->normalizarHora($horario['hora_inicio']);
            $horaFin = $this->normalizarHora($horario['hora_fin']);

            if ($horaFin <= $horaInicio) {
                throw ValidationException::withMessages([
                    'horario.' . $fecha . '.hora_fin' => 'La hora de término del '
                        . $dia->format('d/m/Y') . ' debe ser posterior a la de inicio.',
                ]);
            }

            $bloques[] = [
                'actividad_id' => $actividadId,
                'fecha' => $fecha,
                'dia_semana' => (int) $dia->isoWeekday(),
                'hora_inicio' => $horaInicio,
                'hora_fin' => $horaFin,
                'cupos' => (int) $horario['cupos'],
            ];
        }

        return [
            'usuario_id' => (int) $datos['usuario_id'],
            'anio' => $anio,
            'mes' => $mes,
            'bloques' => $bloques,
        ];
    }

    /** Dos bloques por fecha coinciden solo si es la misma fecha. */
    private function mismoDia(array $a, array $b): bool
    {
        if ($a['fecha'] !== null && $b['fecha'] !== null) {
            return $a['fecha'] === $b['fecha'];
        }

        return $a['dia_semana'] === $b['dia_semana'];
    }

    private function referenciaDia(array $bloque): string
    {
        $nombre = mb_strtolower(Agenda::DIAS[$bloque['dia_semana']] ?? 'día');

        return $bloque['fecha'] !== null
            ? $nombre . ' ' . (int) substr((string) $bloque['fecha'], 8, 2)
            : $nombre;
    }

    private function verificarSolape(array $datos, ?int $ignorarId = null, string $campo = 'hora_inicio'): void
    {
        $fecha = $datos['fecha'] ?? null;

        $choque = Agenda::where('usuario_id', $datos['usuario_id'])
            ->where('anio', $datos['anio'])
            ->where('mes', $datos['mes'])
            ->when($ignorarId, fn ($query) => $query->where('id', '!=', $ignorarId))
            ->where(function ($consulta) use ($datos, $fecha) {
                if ($fecha === null) {
                    // Un bloque semanal cubre todos los bloques de ese día.
                    $consulta->where('dia_semana', $datos['dia_semana']);

                    return;
                }

                $consulta->where(function ($semanal) use ($datos) {
                    $semanal->whereNull('fecha')->where('dia_semana', $datos['dia_semana']);
                })->orWhere('fecha', $fecha);
            })
            ->where('hora_inicio', '<', $datos['hora_fin'])
            ->where('hora_fin', '>', $datos['hora_inicio'])
            ->first();

        if ($choque) {
            $referencia = $choque->esFechaUnica()
                ? 'el ' . mb_strtolower($choque->etiquetaDia())
                : 'de ' . mb_strtolower($choque->nombreDia());

            throw ValidationException::withMessages([
                $campo => 'El profesional ya tiene un bloque ' . $referencia
                    . ' de ' . substr($choque->hora_inicio, 0, 5)
                    . ' a ' . substr($choque->hora_fin, 0, 5)
                    . ' h en ese período.',
            ]);
        }
    }

    private function periodo(Request $request): array
    {
        $ahora = Carbon::now('America/Santiago');

        $anio = (int) $request->query('anio', $ahora->year);
        if ($anio < 2020 || $anio > 2100) {
            $anio = $ahora->year;
        }

        $mes = (int) $request->query('mes', $ahora->month);
        if ($mes < 1 || $mes > 12) {
            $mes = $ahora->month;
        }

        return [$anio, $mes];
    }

    private function enteroPositivo($valor): ?int
    {
        return is_numeric($valor) && (int) $valor > 0 ? (int) $valor : null;
    }

    private function normalizarHora(string $hora): string
    {
        return Carbon::createFromFormat('H:i', $hora)->format('H:i:s');
    }

    /**
     * Carga semanal real: promedia las horas por semana ISO.
     * Un bloque con fecha ocurre una sola vez; sumar su duración como si se
     * repitiera cada semana inflaba las horas de los profesionales con fechas.
     */
    private function horasSemanales(iterable $bloques): float
    {
        $porSemana = [];
        $anio = null;
        $mes = null;

        foreach ($bloques as $bloque) {
            $anio = (int) $bloque->anio;
            $mes = (int) $bloque->mes;
            $horas = $bloque->duracionHoras();

            foreach ($bloque->ocurrenciasEnMes() as $fecha) {
                $clave = $fecha->format('o-W');
                $porSemana[$clave] = ($porSemana[$clave] ?? 0) + $horas;
            }
        }

        if ($porSemana === []) {
            return 0.0;
        }

        // Las semanas cortadas por el borde del mes distorsionan el promedio.
        $completas = array_flip($this->semanasCompletas($anio, $mes));
        $usar = array_intersect_key($porSemana, $completas);

        if ($usar === []) {
            $usar = $porSemana;
        }

        return round(array_sum($usar) / count($usar), 2);
    }

    /** Claves "año-semana" de las semanas ISO que caen completas dentro del mes. */
    private function semanasCompletas(int $anio, int $mes): array
    {
        $dias = [];
        $fecha = Carbon::create($anio, $mes, 1)->startOfDay();

        while ((int) $fecha->month === $mes) {
            $clave = $fecha->format('o-W');
            $dias[$clave] = ($dias[$clave] ?? 0) + 1;
            $fecha->addDay();
        }

        return array_keys(array_filter($dias, fn (int $total) => $total === 7));
    }

    private function resolverUsuario(array $fila, $porRut, $porEmail): ?int
    {
        $rut = $this->claveRut($fila['rut'] ?? '');

        if ($rut !== '' && isset($porRut[$rut])) {
            return (int) $porRut[$rut];
        }

        $email = mb_strtolower(trim((string) ($fila['email'] ?? '')));

        if ($email !== '' && isset($porEmail[$email])) {
            return (int) $porEmail[$email];
        }

        return null;
    }

    private function resolverActividad(array $fila, $porNombre): ?Actividad
    {
        $nombre = $this->normalizarClave((string) ($fila['actividad'] ?? ''));

        if ($nombre === '') {
            return null;
        }

        $candidatas = collect($porNombre[$nombre] ?? []);

        if ($candidatas->isEmpty()) {
            return null;
        }

        $tipo = $this->normalizarClave((string) ($fila['tipo_actividad'] ?? ''));

        if ($tipo !== '') {
            $filtradas = $candidatas->filter(
                fn ($actividad) => $this->normalizarClave((string) $actividad->tipoActividad?->nombre) === $tipo
            );

            return $filtradas->count() === 1 ? $filtradas->first() : null;
        }

        return $candidatas->count() === 1 ? $candidatas->first() : null;
    }

    private function parsearDia(mixed $valor): ?int
    {
        $texto = $this->normalizarClave((string) $valor);

        if ($texto === '') {
            return null;
        }

        if (is_numeric($texto)) {
            $numero = (int) $texto;

            return $numero >= 1 && $numero <= 7 ? $numero : null;
        }

        $indice = array_search($texto, array_map(
            fn ($nombre) => $this->normalizarClave($nombre),
            Agenda::DIAS
        ), true);

        return $indice === false ? null : (int) $indice;
    }

    private function parsearMes(mixed $valor): ?int
    {
        $texto = $this->normalizarClave((string) $valor);

        if ($texto === '') {
            return null;
        }

        if (is_numeric($texto)) {
            $numero = (int) $texto;

            return $numero >= 1 && $numero <= 12 ? $numero : null;
        }

        $indice = array_search($texto, array_map(
            fn ($nombre) => $this->normalizarClave($nombre),
            self::MESES
        ), true);

        return $indice === false ? null : $indice;
    }

    private function parsearHora(mixed $valor): ?string
    {
        $texto = trim((string) $valor);

        if (!preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $texto, $partes)) {
            return null;
        }

        $horas = (int) $partes[1];
        $minutos = (int) $partes[2];

        if ($horas > 23 || $minutos > 59) {
            return null;
        }

        return sprintf('%02d:%02d', $horas, $minutos);
    }

    private function parsearFecha(mixed $valor): ?string
    {
        $texto = trim((string) $valor);

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $texto)) {
            return null;
        }

        $fecha = Carbon::createFromFormat('Y-m-d', $texto);

        return $fecha->format('Y-m-d') === $texto ? $texto : null;
    }

    /** Lee el archivo y devuelve filas asociativas con el número de línea original. */
    private function leerFilasAgenda(string $ruta, string $extension): array
    {
        $matriz = [];

        if ($extension === 'xlsx') {
            $matriz = IOFactory::load($ruta)->getActiveSheet()->toArray(null, true, true, false);
        } else {
            $contenido = (string) file_get_contents($ruta);
            $contenido = preg_replace('/^\xEF\xBB\xBF/', '', $contenido);
            $lineas = preg_split('/\r\n|\n|\r/', (string) $contenido);

            $primera = $lineas[0] ?? '';
            $delimitador = substr_count($primera, ';') > substr_count($primera, ',') ? ';' : ',';

            foreach ($lineas as $linea) {
                // Se conservan las líneas vacías para que el número informado
                // en los errores coincida con el del archivo original.
                $matriz[] = str_getcsv($linea, $delimitador);
            }
        }

        return $this->asociarColumnas($matriz);
    }

    /** Convierte la matriz en filas con encabezados normalizados. */
    private function asociarColumnas(array $matriz): array
    {
        $alias = [
            'dia' => 'dia_semana',
            'dias' => 'dia_semana',
            'dia_de_la_semana' => 'dia_semana',
            'inicio' => 'hora_inicio',
            'hora_desde' => 'hora_inicio',
            'termino' => 'hora_fin',
            'hora_termino' => 'hora_fin',
            'fin' => 'hora_fin',
            'cupo' => 'cupos',
            'ano' => 'anio',
            'tipo' => 'tipo_actividad',
            'correo' => 'email',
        ];

        $encabezados = null;
        $filas = [];

        foreach ($matriz as $indice => $fila) {
            $valores = array_map(fn ($valor) => trim((string) $valor), $fila);

            if (implode('', $valores) === '') {
                continue;
            }

            if ($encabezados === null) {
                $encabezados = array_map(function ($valor) use ($alias) {
                    $clave = $this->normalizarClave($valor);

                    return $alias[$clave] ?? $clave;
                }, $valores);

                continue;
            }

            $asociada = ['_linea' => $indice + 1];

            foreach ($encabezados as $posicion => $columna) {
                if ($columna === '') {
                    continue;
                }

                $asociada[$columna] = $valores[$posicion] ?? '';
            }

            $filas[] = $asociada;
        }

        return $filas;
    }

    private function normalizarClave(string $valor): string
    {
        $valor = mb_strtolower(trim($valor));
        $valor = strtr($valor, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        ]);
        $valor = preg_replace('/[^a-z0-9]+/', '_', $valor);

        return trim((string) $valor, '_');
    }

    private function claveRut(mixed $rut): string
    {
        return preg_replace('/[^0-9k]/i', '', mb_strtoupper((string) $rut)) ?? '';
    }
}
