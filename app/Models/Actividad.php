<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Actividad extends Model
{
    protected $table = 'actividades';

    protected $fillable = [
        'tipo_actividad_id',
        'codigo',
        'nombre',
        'establecimiento_id',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function tipoActividad(): BelongsTo
    {
        return $this->belongsTo(TipoActividad::class);
    }

    public function establecimiento(): BelongsTo
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionHora::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function disponibleEn(?int $establecimientoId): bool
    {
        return $this->establecimiento_id === null
            || (int) $this->establecimiento_id === (int) $establecimientoId;
    }
}
