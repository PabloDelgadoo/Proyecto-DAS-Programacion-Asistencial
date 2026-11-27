<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\Bitacora;
use App\Models\TipoActividad;
use App\Models\Usuario;
use App\Services\PlantillaAgendaDas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Carga la agenda semanal de un profesional desde la planilla que entrega la
 * DAS (días en columnas y la hora de cada cupo a la izquierda).
 */
class AgendaDasController extends Controller
{
    private const MESES = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
    ];

    private const DIAS = [1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];

    public function importar(Request $request, PlantillaAgendaDas $plantilla)
    {
        abort_unless(Auth::user()?->rol === 'Administrador', 403, 'No tienes permiso para cargar agendas.');

        $datos = $request->validate([
            'usuario_id' => 'required|integer|exists:usuarios,id',
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|min:2020|max:2100',
            'archivo' => 'required|file|max:4096',
            'reemplazar' => 'nullable|boolean',
        ], [
            'usuario_id.required' => 'Selecciona el profesional.',
            'usuario_id.exists' => 'El profesional seleccionado no existe.',
            'mes.required' => 'Selecciona el mes.',
            'anio.required' => 'Indica el año.',
            'archivo.required' => 'Selecciona la planilla de la agenda.',
            'archivo.file' => 'El archivo no es válido.',
            'archivo.max' => 'El archivo no puede superar los 4 MB.',
        ]);

        $volver = fn () => redirect()
            ->route('agendas.index', ['mes' => $datos['mes'], 'anio' => $datos['anio'], 'usuario_id' => $datos['usuario_id']])
            ->withInput($request->except('archivo'));

        $usuario = Usuario::findOrFail($datos['usuario_id']);
        if ($usuario->rol !== 'Usuario') {
            return $volver()->with('error', 'La agenda solo se puede cargar a un profesional con rol Usuario.');
        }

        $extension = strtolower((string) $request->file('archivo')->getClientOriginalExtension());
        if (!in_array($extension, ['xlsx', 'xls', 'ods', 'csv'], true)) {
            return $volver()->with('error', 'Formato no admitido. Sube la planilla en Excel (XLSX o XLS).');
        }

        try {
            $resultado = $plantilla->leer($request->file('archivo')->getRealPath());
        } catch (\InvalidArgumentException $e) {
            return $volver()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return $volver()->with('error', 'No se pudo leer la planilla. Revisa que sea un archivo Excel válido.');
        }

        $anio = (int) $datos['anio'];
        $mes = (int) $datos['mes'];
        $reemplazar = (bool) ($datos['reemplazar'] ?? false);

        // Sin reemplazar, la agenda nueva no puede chocar con la que ya existe.
        if (!$reemplazar) {
            $existentes = Agenda::delUsuario($usuario->id)->delPeriodo($anio, $mes)->get();

            foreach ($resultado['bloques'] as $bloque) {
                $choque = $existentes->first(fn (Agenda $a) => (int) $a->dia_semana === $bloque['dia_semana']
                    && substr($a->hora_inicio, 0, 5) < $bloque['hora_fin']
                    && substr($a->hora_fin, 0, 5) > $bloque['hora_inicio']);

                if ($choque) {
                    return $volver()->with(
                        'error',
                        'El profesional ya tiene agenda el ' . self::DIAS[$bloque['dia_semana']] . ' de '
                        . substr($choque->hora_inicio, 0, 5) . ' a ' . substr($choque->hora_fin, 0, 5)
                        . ' en ' . self::MESES[$mes] . '. Marca "Reemplazar la agenda del mes" para cargarla de nuevo.'
                    );
                }
            }
        }

        $nuevas = [];

        DB::transaction(function () use ($resultado, $usuario, $anio, $mes, $reemplazar, &$nuevas) {
            $actividades = $this->resolverActividades($resultado['actividades'], $nuevas);

            if ($reemplazar) {
                // Uno por uno, para que la bitácora registre cada bloque quitado
                Agenda::delUsuario($usuario->id)->delPeriodo($anio, $mes)->get()->each->delete();
            }

            foreach ($resultado['bloques'] as $bloque) {
                Agenda::create([
                    'usuario_id' => $usuario->id,
                    'actividad_id' => $actividades[$bloque['clave']],
                    'anio' => $anio,
                    'mes' => $mes,
                    'fecha' => null,
                    'dia_semana' => $bloque['dia_semana'],
                    'hora_inicio' => $bloque['hora_inicio'] . ':00',
                    'hora_fin' => $bloque['hora_fin'] . ':00',
                    'cupos' => $bloque['cupos'],
                    'observacion' => $bloque['observacion'],
                ]);
            }
        });

        $total = count($resultado['bloques']);
        $nombre = trim($usuario->nombre . ' ' . $usuario->apellido);
        $periodo = self::MESES[$mes] . ' ' . $anio;

        Bitacora::registrar(
            'Importación',
            'Agendas',
            'Cargó la agenda DAS de ' . $nombre . ' para ' . $periodo . ' (' . $total . ' bloques)'
                . ($reemplazar ? ', reemplazando la anterior' : '')
        );

        $mensaje = 'Se cargó la agenda de ' . $nombre . ' para ' . $periodo . ': ' . $total . ' bloques semanales con '
            . collect($resultado['bloques'])->sum('cupos') . ' cupos por semana.';

        if ($nuevas !== []) {
            $mensaje .= ' Se agregaron al catálogo: ' . implode(', ', $nuevas) . '.';
        }

        return redirect()
            ->route('agendas.index', ['mes' => $mes, 'anio' => $anio, 'usuario_id' => $usuario->id])
            ->with('success', $mensaje);
    }

    /**
     * Devuelve el id de actividad de cada clave. Usa la del catálogo con el
     * mismo nombre (sin importar tildes ni mayúsculas) y crea las que faltan.
     *
     * @return array<string, int>
     */
    private function resolverActividades(array $actividades, array &$nuevas): array
    {
        $plantilla = app(PlantillaAgendaDas::class);
        $catalogo = Actividad::all()->groupBy(fn (Actividad $a) => $plantilla->normalizar((string) $a->nombre));

        $ids = [];
        $tipo = null;

        foreach ($actividades as $clave => $nombre) {
            $existente = collect($catalogo[$clave] ?? [])->sortByDesc('activo')->first();

            if ($existente) {
                if (!$existente->activo) {
                    $existente->activo = true;
                    $existente->save();
                }
                $ids[$clave] = (int) $existente->id;
                continue;
            }

            $tipo ??= TipoActividad::firstOrCreate(
                ['codigo' => 'otra'],
                ['nombre' => 'Otra actividad', 'activo' => true]
            );

            $ids[$clave] = (int) Actividad::create([
                'tipo_actividad_id' => $tipo->id,
                'codigo' => $this->codigoLibre($clave),
                'nombre' => $nombre,
                'establecimiento_id' => null,
                'activo' => true,
            ])->id;

            $nuevas[] = $nombre;
        }

        return $ids;
    }

    /** Código único de hasta 30 caracteres, por ejemplo "AG-CONTROL-SM". */
    private function codigoLibre(string $clave): string
    {
        $base = 'AG-' . Str::upper(Str::limit(str_replace('_', '-', $clave), 24, ''));
        $codigo = $base;
        $n = 2;

        while (Actividad::where('codigo', $codigo)->exists()) {
            $codigo = Str::limit($base, 26, '') . '-' . $n++;
        }

        return $codigo;
    }
}
