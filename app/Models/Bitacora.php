<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Bitacora extends Model
{
    protected $table = 'bitacoras';

    protected $fillable = [
        'usuario_id',
        'accion',
        'modulo',
        'descripcion',
        'cambios',
        'ip',
    ];

    protected $casts = [
        'cambios' => 'array',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Guarda un registro en la bitácora.
     *
     * Si algo falla al guardar (por ejemplo, la tabla aún no existe),
     * el error se reporta en el log pero NO interrumpe la acción del usuario.
     */
    public static function registrar(
        string $accion,
        string $modulo,
        string $descripcion,
        ?array $cambios = null,
        ?int $usuarioId = null
    ): void {
        try {
            static::create([
                'usuario_id' => $usuarioId ?? Auth::id(),
                'accion' => $accion,
                'modulo' => $modulo,
                'descripcion' => mb_substr($descripcion, 0, 255),
                'cambios' => $cambios ?: null,
                'ip' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
