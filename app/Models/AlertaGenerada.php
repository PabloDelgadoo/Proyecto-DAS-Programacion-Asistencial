<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlertaGenerada extends Model
{
    protected $table = 'alertas_generadas';

    protected $fillable = [
        'regla_id',
        'tipo',
        'titulo',
        'mensaje',
        'referencia',
        'referencia_tipo',
        'referencia_id',
        'periodo',
        'valor',
        'umbral',
        'destinatarios',
        'correo_estado',
        'correo_detalle',
    ];

    protected $casts = [
        'valor' => 'float',
        'umbral' => 'float',
        'destinatarios' => 'integer',
    ];

    public function regla(): BelongsTo
    {
        return $this->belongsTo(ReglaAlerta::class, 'regla_id');
    }

    /** Nombre legible del período (2026-10 → octubre 2026). */
    public function periodoLegible(): ?string
    {
        if (!$this->periodo || !str_contains($this->periodo, '-')) {
            return null;
        }

        [$anio, $mes] = explode('-', $this->periodo);

        $meses = [
            1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
            'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre',
        ];

        return ($meses[(int) $mes] ?? 'mes') . ' ' . $anio;
    }

    /** Etiqueta y color del resultado del envío por correo. */
    public function estadoCorreo(): array
    {
        return match ($this->correo_estado) {
            'enviado' => ['etiqueta' => 'Enviado', 'clase' => 'tono-cumplida'],
            'error' => ['etiqueta' => 'Error', 'clase' => 'tono-sin'],
            'sin_destinatarios' => ['etiqueta' => 'Sin destinatarios', 'clase' => 'tono-neutro'],
            'sin_configurar' => ['etiqueta' => 'Correo desactivado', 'clase' => 'tono-neutro'],
            default => ['etiqueta' => 'Sin correo', 'clase' => 'tono-neutro'],
        };
    }
}
