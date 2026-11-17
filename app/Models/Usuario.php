<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Establecimiento;
class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'rut',
        'usuario',
        'email',
        'password',
        'rol',
        'estado',
        'establecimiento_id',
        'profesion',
        'especialidad',
        'horas_semana',
        'disponibilidad',
        'foto_perfil',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'horas_semana' => 'integer',
        'disponibilidad' => 'array',
    ];
 public function establecimientoAsignado(): BelongsTo
{
    return $this->belongsTo(Establecimiento::class, 'establecimiento_id');
}
public function consultas()
{
    return $this->hasMany(\App\Models\Consulta::class, 'usuario_id');
}
public function asignacionesHoras()
{
    return $this->hasMany(
        \App\Models\AsignacionHora::class,
        'usuario_id'
    );
}
public function agendas()
{
    return $this->hasMany(
        \App\Models\Agenda::class,
        'usuario_id'
    );
}
}