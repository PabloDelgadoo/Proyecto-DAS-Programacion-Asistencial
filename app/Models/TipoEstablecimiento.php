<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEstablecimiento extends Model
{
    protected $table = 'tipos_establecimiento';

    protected $fillable = [
        'codigo',
        'nombre',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function establecimientos(): HasMany
    {
        return $this->hasMany(Establecimiento::class, 'tipo_establecimiento_id');
    }
}
