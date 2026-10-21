<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class Consulta extends Model
{
    protected $table = 'consultas';

    protected $fillable = [
        // Campos que usa hoy el sistema (asignación desde Usuarios y "Mis consultas").
        'usuario_id',
        'nombre',
        'meta_mensual',
        'realizadas',
        // Campos del nuevo modelo de consultas (aún sin migración).
        'codigo',
        'establecimiento_id',
        'solicitante_id',
        'asignado_a',       // ID del usuario responsable (ej: Juan Pérez)
        'asunto',
        'descripcion',
        'prioridad',        // 'alta', 'media', 'baja'
        'estado',           // 'pendiente', 'en_revision', 'resuelta'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
    public function asignado()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }

    // Relación con el usuario que creó la consulta
    public function solicitante()
    {
        return $this->belongsTo(User::class, 'solicitante_id');
    }

    // Establecimiento asociado (CESFAM, CECOSF, etc.)
    public function establecimiento()
    {
        return $this->belongsTo(Establecimiento::class);
    }
}