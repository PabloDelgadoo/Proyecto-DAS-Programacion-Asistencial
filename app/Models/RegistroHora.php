<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Horas que un trabajador registró en una tarea en un día determinado. */
class RegistroHora extends Model
{
    protected $table = 'registros_horas';

    protected $fillable = [
        'usuario_id',
        'asignacion_hora_id',
        'fecha',
        'horas',
        'comentario',
    ];

    protected $casts = [
        'fecha' => 'date',
        'horas' => 'decimal:2',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(AsignacionHora::class, 'asignacion_hora_id');
    }
}
