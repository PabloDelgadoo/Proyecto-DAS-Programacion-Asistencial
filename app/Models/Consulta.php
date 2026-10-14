<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class Consulta extends Model
{
    protected $table = 'consultas';

    protected $fillable = [
        'usuario_id',
        'nombre',
        'meta_mensual',
        'realizadas',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}