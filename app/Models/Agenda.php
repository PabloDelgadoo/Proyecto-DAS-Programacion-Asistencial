<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    protected $table = 'agendas';

    protected $fillable = [
        'usuario_id',
        'actividad_id',
        'anio',
        'mes',
        'fecha',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'cupos',
        'observacion',
    ];

    protected $casts = [
        'anio' => 'integer',
        'mes' => 'integer',
        'fecha' => 'date',
        'dia_semana' => 'integer',
        'cupos' => 'integer',
    ];

    public const DIAS = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function scopeDelPeriodo($query, int $anio, int $mes)
    {
        return $query->where('anio', $anio)->where('mes', $mes);
    }

    public function scopeDelUsuario($query, int $usuarioId)
    {
        return $query->where('usuario_id', $usuarioId);
    }

    public function nombreDia(): string
    {
        return self::DIAS[$this->dia_semana] ?? 'Día no válido';
    }

    /** Nombre del día con su fecha cuando el bloque es de una fecha puntual. */
    public function etiquetaDia(): string
    {
        return $this->fecha !== null
            ? $this->nombreDia() . ' ' . $this->fecha->day
            : $this->nombreDia();
    }

    public function esFechaUnica(): bool
    {
        return $this->fecha !== null;
    }

    public function duracionHoras(): float
    {
        $inicio = CarbonImmutable::parse($this->hora_inicio);
        $fin = CarbonImmutable::parse($this->hora_fin);

        return max(0, round($inicio->diffInMinutes($fin) / 60, 2));
    }

    /**
     * Fechas del mes que caen en el día de semana configurado.
     */
    public function ocurrenciasEnMes(): array
    {
        if ($this->fecha !== null) {
            $fecha = CarbonImmutable::parse($this->fecha->format('Y-m-d'));

            return $fecha->year === $this->anio && $fecha->month === $this->mes
                ? [$fecha]
                : [];
        }

        $fechas = [];
        $fecha = CarbonImmutable::create($this->anio, $this->mes, 1);

        while ($fecha->month === $this->mes) {
            if ($fecha->isoWeekday() === $this->dia_semana) {
                $fechas[] = $fecha;
            }
            $fecha = $fecha->addDay();
        }

        return $fechas;
    }

    public function horasDelMes(): float
    {
        return round(count($this->ocurrenciasEnMes()) * $this->duracionHoras(), 2);
    }
}
