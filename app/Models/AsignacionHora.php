<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignacionHora extends Model
{
    protected $table = 'asignacion_horas';

    protected $fillable = [
        'usuario_id',
        'actividad_id',
        'mes',
        'anio',
        'horas_programadas',
        'horas_ejecutadas',
        'fecha_limite',
    ];

    protected $casts = [
        'fecha_limite' => 'date',
        'horas_programadas' => 'decimal:2',
        'horas_ejecutadas' => 'decimal:2',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }
}
