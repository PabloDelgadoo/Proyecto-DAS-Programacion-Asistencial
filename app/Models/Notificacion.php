<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'usuario_id',
        'tipo',
        'titulo',
        'mensaje',
        'url',
        'referencia_tipo',
        'referencia_id',
        'leida_at',
    ];

    protected $casts = [
        'leida_at' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /** Solo las que todavía no se han leído. */
    public function scopeNoLeidas($query)
    {
        return $query->whereNull('leida_at');
    }

    /** Ícono y color según el tipo (se usan en la campana y en la página). */
    public function estilo(): array
    {
        return match ($this->tipo) {
            'completada' => ['icono' => 'bi-check2-circle', 'tono' => 'notif-verde'],
            'por_vencer' => ['icono' => 'bi-hourglass-split', 'tono' => 'notif-amarillo'],
            'vencida' => ['icono' => 'bi-exclamation-triangle', 'tono' => 'notif-rojo'],
            default => ['icono' => 'bi-bell', 'tono' => 'notif-azul'],
        };
    }
}
