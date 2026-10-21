<?php

namespace App\Models;
use App\Models\AsignacionHora;
use App\Exports\CumplimientoExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Model;

class AsignacionHora extends Model
{
    protected $table = 'asignacion_horas';

    protected $fillable = [
        'usuario_id',
        'nombre',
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
}