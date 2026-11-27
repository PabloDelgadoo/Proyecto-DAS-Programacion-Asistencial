<?php

namespace App\Observers;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\AsignacionHora;
use App\Models\Bitacora;
use App\Models\Consulta;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * Escucha cuando se crea, modifica o elimina un registro de los modelos
 * principales y lo anota automáticamente en la bitácora.
 * Así no hay que acordarse de registrar nada en cada controlador.
 */
class BitacoraObserver
{
    /** Campos que no se muestran en la bitácora (técnicos o sensibles). */
    private const CAMPOS_IGNORADOS = ['id', 'created_at', 'updated_at', 'remember_token', 'password'];

    /** Nombres legibles de los campos. */
    private const ETIQUETAS = [
        'nombre' => 'Nombre',
        'apellido' => 'Apellido',
        'rut' => 'RUT',
        'usuario' => 'Cuenta',
        'email' => 'Correo',
        'rol' => 'Rol',
        'estado' => 'Estado',
        'establecimiento_id' => 'Establecimiento',
        'establecimiento' => 'Establecimiento',
        'tipo_actividad_id' => 'Tipo de actividad',
        'activo' => 'Estado',
        'foto_perfil' => 'Foto de perfil',
        'usuario_id' => 'Usuario',
        'meta_mensual' => 'Meta mensual',
        'realizadas' => 'Realizadas',
        'mes' => 'Mes',
        'anio' => 'Año',
        'horas_programadas' => 'Horas programadas',
        'horas_ejecutadas' => 'Horas ejecutadas',
        'fecha_limite' => 'Fecha límite',
        'dia_semana' => 'Día de la semana',
        'hora_inicio' => 'Hora de inicio',
        'hora_fin' => 'Hora de término',
        'cupos' => 'Cupos',
        'observacion' => 'Observación',
        'codigo' => 'Código',
        'asunto' => 'Asunto',
        'descripcion' => 'Descripción',
        'prioridad' => 'Prioridad',
        'solicitante_id' => 'Solicitante',
        'asignado_a' => 'Asignado a',
    ];

    private const MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    public function created(Model $modelo): void
    {
        $cambios = [];

        foreach ($modelo->getAttributes() as $campo => $valor) {
            if ($this->ignorar($campo) || $valor === null || $valor === '') {
                continue;
            }

            $cambios[] = [
                'campo' => $this->etiqueta($campo),
                'antes' => null,
                'despues' => $this->formatear($campo, $valor),
            ];
        }

        Bitacora::registrar(
            'Creación',
            $this->modulo($modelo),
            'Creó ' . $this->describir($modelo),
            $cambios
        );
    }

    public function updated(Model $modelo): void
    {
        $cambios = [];

        foreach (array_keys($modelo->getChanges()) as $campo) {
            if ($campo === 'password') {
                $cambios[] = ['campo' => 'Contraseña', 'antes' => '••••••', 'despues' => 'Actualizada'];
                continue;
            }

            if ($this->ignorar($campo)) {
                continue;
            }

            $cambios[] = [
                'campo' => $this->etiqueta($campo),
                'antes' => $this->formatear($campo, $modelo->getRawOriginal($campo)),
                'despues' => $this->formatear($campo, $modelo->getAttributes()[$campo] ?? null),
            ];
        }

        // Si solo cambiaron campos técnicos (ej. remember_token al cerrar sesión) no se registra nada.
        if (empty($cambios)) {
            return;
        }

        [$accion, $modulo, $descripcion] = $this->describirActualizacion($modelo);

        Bitacora::registrar($accion, $modulo, $descripcion, $cambios);
    }

    public function deleted(Model $modelo): void
    {
        $cambios = [];

        foreach ($modelo->getAttributes() as $campo => $valor) {
            if ($this->ignorar($campo) || $valor === null || $valor === '') {
                continue;
            }

            $cambios[] = [
                'campo' => $this->etiqueta($campo),
                'antes' => $this->formatear($campo, $valor),
                'despues' => null,
            ];
        }

        Bitacora::registrar(
            'Eliminación',
            $this->modulo($modelo),
            'Eliminó ' . $this->describir($modelo),
            $cambios
        );
    }

    /* ----------------------------------------------------------------- */

    /** Decide la acción, el módulo y el texto para una actualización. */
    private function describirActualizacion(Model $modelo): array
    {
        $cambiados = array_keys($modelo->getChanges());

        if ($modelo instanceof Usuario) {
            $esMiPerfil = Auth::id() !== null && (int) Auth::id() === (int) $modelo->getKey();

            $soloFoto = in_array('foto_perfil', $cambiados, true)
                && array_diff($cambiados, ['foto_perfil', 'updated_at']) === [];

            if ($esMiPerfil && $soloFoto) {
                return ['Actualización', 'Mi perfil', 'Cambió su foto de perfil'];
            }

            if ($esMiPerfil) {
                return ['Actualización', 'Mi perfil', 'Actualizó sus datos personales'];
            }

            if (in_array('estado', $cambiados, true) && count(array_diff($cambiados, ['estado', 'updated_at'])) === 0) {
                $verbo = $modelo->estado ? 'Activó' : 'Desactivó';

                return ['Cambio de estado', 'Usuarios', $verbo . ' ' . $this->describir($modelo)];
            }
        }

        if ($modelo instanceof Consulta
            && array_diff($cambiados, ['realizadas', 'updated_at']) === []
            && (int) $modelo->realizadas === (int) $modelo->getRawOriginal('realizadas') + 1) {
            return ['Actualización', 'Consultas', 'Sumó una consulta realizada a ' . $this->describir($modelo)];
        }

        // El usuario registró horas trabajadas en su propia tarea
        if ($modelo instanceof AsignacionHora
            && array_diff($cambiados, ['horas_ejecutadas', 'updated_at']) === []
            && Auth::id() !== null
            && (int) Auth::id() === (int) $modelo->usuario_id) {
            $sumadas = (float) $modelo->horas_ejecutadas - (float) $modelo->getRawOriginal('horas_ejecutadas');

            return ['Registro de horas', $this->modulo($modelo), 'Registró ' . number_format($sumadas, 2, ',', '.') . ' h en ' . $this->describir($modelo)];
        }

        return ['Actualización', $this->modulo($modelo), 'Modificó ' . $this->describir($modelo)];
    }

    private function modulo(Model $modelo): string
    {
        return match (true) {
            $modelo instanceof Usuario => 'Usuarios',
            $modelo instanceof Consulta => 'Consultas',
            $modelo instanceof AsignacionHora => 'Asignación de tareas',
            $modelo instanceof Establecimiento => 'Establecimientos',
            $modelo instanceof Actividad => 'Actividades',
            $modelo instanceof Agenda => 'Agendas',
            default => class_basename($modelo),
        };
    }

    /** Texto corto que identifica el registro: "al usuario Juan Pérez". */
    private function describir(Model $modelo): string
    {
        if ($modelo instanceof Usuario) {
            return 'al usuario ' . trim($modelo->nombre . ' ' . $modelo->apellido);
        }

        if ($modelo instanceof Consulta) {
            // Compatible con la versión actual (nombre/usuario_id) y la nueva de Pablo (asunto/codigo/asignado_a).
            $titulo = $modelo->nombre ?? $modelo->asunto ?? $modelo->codigo ?? ('#' . $modelo->getKey());
            $responsable = $modelo->usuario_id ?? $modelo->asignado_a ?? null;

            return 'la consulta «' . $titulo . '»' . ($responsable ? ' de ' . $this->nombreUsuario($responsable) : '');
        }

        if ($modelo instanceof AsignacionHora) {
            $periodo = (self::MESES[(int) $modelo->mes] ?? $modelo->mes) . ' ' . $modelo->anio;
            $actividad = $modelo->actividad?->nombre;
            $sujeto = $actividad ? 'la tarea «' . $actividad . '»' : 'la asignación de tareas';

            return $sujeto . ' de ' . $this->nombreUsuario($modelo->usuario_id) . ' (' . $periodo . ')';
        }

        if ($modelo instanceof Establecimiento) {
            return 'el establecimiento «' . $modelo->nombre . '»';
        }

        if ($modelo instanceof Actividad) {
            return 'la actividad «' . $modelo->nombre . '»';
        }

        if ($modelo instanceof Agenda) {
            $periodo = (self::MESES[(int) $modelo->mes] ?? $modelo->mes) . ' ' . $modelo->anio;
            $dia = Agenda::DIAS[(int) $modelo->dia_semana] ?? 'día ' . $modelo->dia_semana;
            $inicio = substr((string) $modelo->hora_inicio, 0, 5);
            $fin = substr((string) $modelo->hora_fin, 0, 5);

            return 'el bloque de agenda de ' . $this->nombreUsuario($modelo->usuario_id)
                . ' (' . $dia . ' ' . $inicio . '–' . $fin . ', ' . $periodo . ')';
        }

        return 'el registro #' . $modelo->getKey();
    }

    private function ignorar(string $campo): bool
    {
        return in_array($campo, self::CAMPOS_IGNORADOS, true);
    }

    private function etiqueta(string $campo): string
    {
        return self::ETIQUETAS[$campo] ?? ucfirst(str_replace('_', ' ', $campo));
    }

    /** Convierte un valor guardado en algo legible para la bitácora. */
    private function formatear(string $campo, mixed $valor): ?string
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        try {
            return match ($campo) {
                // Usuarios: 1/0 → Activo/Inactivo. Consultas: 'en_revision' → 'En revision'.
                'estado' => (is_bool($valor) || is_numeric($valor))
                    ? (((bool) $valor) ? 'Activo' : 'Inactivo')
                    : ucfirst(str_replace('_', ' ', (string) $valor)),
                'activo' => ((bool) $valor) ? 'Activa' : 'Inactiva',
                'tipo_actividad_id' => TipoActividad::find($valor)?->nombre ?? ('#' . $valor),
                'establecimiento_id' => Establecimiento::find($valor)?->nombre ?? ('#' . $valor),
                'actividad_id' => Actividad::find($valor)?->nombre ?? ('#' . $valor),
                'usuario_id', 'asignado_a', 'solicitante_id' => $this->nombreUsuario($valor),
                'prioridad' => ucfirst((string) $valor),
                'mes' => self::MESES[(int) $valor] ?? (string) $valor,
                'dia_semana' => Agenda::DIAS[(int) $valor] ?? (string) $valor,
                'hora_inicio', 'hora_fin' => substr((string) $valor, 0, 5),
                'fecha_limite' => Carbon::parse($valor)->format('d/m/Y'),
                'horas_programadas', 'horas_ejecutadas' => number_format((float) $valor, 2, ',', '.') . ' h',
                'foto_perfil' => 'Imagen cargada',
                default => is_scalar($valor) ? (string) $valor : json_encode($valor),
            };
        } catch (\Throwable $e) {
            return is_scalar($valor) ? (string) $valor : null;
        }
    }

    private function nombreUsuario(mixed $id): string
    {
        $usuario = $id ? Usuario::find($id) : null;

        return $usuario ? trim($usuario->nombre . ' ' . $usuario->apellido) : 'usuario #' . $id;
    }
}
