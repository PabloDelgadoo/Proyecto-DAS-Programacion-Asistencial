<?php

namespace App\Services;

use App\Mail\AlertaMail;
use App\Models\AlertaGenerada;
use App\Models\Configuracion;
use App\Models\ReglaAlerta;
use App\Models\Usuario;
use Illuminate\Support\Facades\Mail;

/**
 * Deja la traza de cada alerta que se dispara y, si corresponde, la envía por correo.
 *
 * La alerta se registra una sola vez por referencia (tipo + origen), igual que las
 * notificaciones, para no duplicar el historial ni los correos.
 */
class RegistroAlertas
{
    /** ¿Está activo el canal de correo? */
    public static function correoActivo(): bool
    {
        return Configuracion::obtener('alertas_correo_activo', '1') === '1';
    }

    /**
     * Correos que reciben las alertas: los configurados en Configuración y, si no
     * hay ninguno, el correo de los administradores activos.
     */
    public static function destinatarios(): array
    {
        $configurados = (string) Configuracion::obtener('alertas_correo_destinatarios', '');

        $lista = collect(preg_split('/[,;\s]+/', $configurados))
            ->map(fn ($correo) => trim((string) $correo))
            ->filter(fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL))
            ->values();

        if ($lista->isEmpty()) {
            $lista = Usuario::where('rol', 'Administrador')
                ->where('estado', true)
                ->pluck('email')
                ->filter(fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL))
                ->values();
        }

        return $lista->unique()->values()->all();
    }

    /**
     * Registra la alerta y, si $enviarCorreo, la envía a los destinatarios.
     * Las ejecuciones automáticas (al abrir una página) solo dejan la traza.
     */
    public static function registrar(
        ?ReglaAlerta $regla,
        string $tipo,
        string $titulo,
        string $mensaje,
        ?string $url,
        string $referencia,
        ?string $referenciaTipo = null,
        ?int $referenciaId = null,
        ?string $periodo = null,
        ?float $valor = null,
        ?float $umbral = null,
        bool $enviarCorreo = false
    ): AlertaGenerada {
        $registro = AlertaGenerada::create([
            'regla_id' => $regla?->id,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => mb_substr($mensaje, 0, 500),
            'referencia' => $referencia,
            'referencia_tipo' => $referenciaTipo,
            'referencia_id' => $referenciaId,
            'periodo' => $periodo,
            'valor' => $valor,
            'umbral' => $umbral,
            'destinatarios' => 0,
            'correo_estado' => 'sin_correo',
        ]);

        if (!$enviarCorreo) {
            return $registro;
        }

        if (!self::correoActivo()) {
            $registro->update(['correo_estado' => 'sin_configurar']);

            return $registro;
        }

        $destinatarios = self::destinatarios();

        if ($destinatarios === []) {
            $registro->update(['correo_estado' => 'sin_destinatarios']);

            return $registro;
        }

        try {
            Mail::to($destinatarios)->send(new AlertaMail(
                $titulo,
                $mensaje,
                $regla?->nombre,
                $registro->periodoLegible(),
                $url
            ));

            $registro->update([
                'destinatarios' => count($destinatarios),
                'correo_estado' => 'enviado',
                'correo_detalle' => implode(', ', $destinatarios),
            ]);
        } catch (\Throwable $e) {
            report($e);

            $registro->update([
                'destinatarios' => count($destinatarios),
                'correo_estado' => 'error',
                'correo_detalle' => mb_substr($e->getMessage(), 0, 500),
            ]);
        }

        return $registro;
    }
}
