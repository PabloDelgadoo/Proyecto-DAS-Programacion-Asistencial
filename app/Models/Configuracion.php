<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'clave',
        'valor',
        'descripcion',
    ];

    public static function obtener(string $clave, ?string $porDefecto = null): ?string
    {
        return static::where('clave', $clave)->value('valor') ?? $porDefecto;
    }

    public static function actualizar(string $clave, string $valor): void
    {
        static::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor]
        );
    }

    /** Umbrales del semáforo, saneados para que rojo < amarillo < verde. */
    public static function umbrales(): array
    {
        $amarillo = max(1, min(99, (int) static::obtener('semaforo_umbral_amarillo', '50')));
        $verde = max(2, min(100, (int) static::obtener('semaforo_umbral_verde', '80')));

        if ($verde <= $amarillo) {
            $verde = $amarillo + 1;
        }

        return [
            'amarillo' => $amarillo,
            'verde' => $verde,
        ];
    }
}
