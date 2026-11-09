<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Establecimiento extends Model
{
    protected $table = 'establecimientos';

    protected $fillable = [
        'nombre',
        'tipo_establecimiento_id',
        'codigo',
        'comuna',
        'direccion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function tipoEstablecimiento(): BelongsTo
    {
        return $this->belongsTo(TipoEstablecimiento::class, 'tipo_establecimiento_id');
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'establecimiento_id');
    }
}
