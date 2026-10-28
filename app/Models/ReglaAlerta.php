<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReglaAlerta extends Model
{
    protected $table = 'reglas_alerta';

    protected $fillable = [
        'clave',
        'nombre',
        'descripcion',
        'tipo',
        'parametros',
        'activa',
    ];

    protected $casts = [
        'parametros' => 'array',
        'activa' => 'boolean',
    ];

    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    public function parametro(string $clave, $porDefecto = null)
    {
        return $this->parametros[$clave] ?? $porDefecto;
    }
}
