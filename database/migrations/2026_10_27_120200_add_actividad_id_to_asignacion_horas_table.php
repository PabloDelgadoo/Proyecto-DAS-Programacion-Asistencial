<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->foreignId('actividad_id')
                ->nullable()
                ->after('usuario_id')
                ->constrained('actividades')
                ->restrictOnDelete();
        });

        $tipos = DB::table('tipos_actividad')->pluck('id', 'codigo');

        $porNombre = [];
        foreach (DB::table('actividades')->get(['id', 'nombre']) as $actividad) {
            $porNombre[$this->normalizar($actividad->nombre)] = $actividad->id;
        }

        $codigosUsados = DB::table('actividades')->pluck('codigo')->all();
        $sinClasificarId = null;

        DB::table('asignacion_horas')
            ->select('id', 'nombre')
            ->orderBy('id')
            ->chunkById(200, function ($filas) use (&$porNombre, &$codigosUsados, &$sinClasificarId, $tipos) {
                foreach ($filas as $fila) {
                    $nombre = Str::limit(trim((string) $fila->nombre), 120, '');

                    if ($nombre === '') {
                        if ($sinClasificarId === null) {
                            $sinClasificarId = $this->crearActividad('SIN-CLASIFICAR', 'Actividad sin clasificar', 'otra', $tipos);
                        }
                        $actividadId = $sinClasificarId;
                    } else {
                        $clave = $this->normalizar($nombre);

                        if (!isset($porNombre[$clave])) {
                            $porNombre[$clave] = $this->crearActividad(
                                $this->codigoUnico($nombre, $codigosUsados),
                                $nombre,
                                $this->tipoPara($nombre),
                                $tipos
                            );
                        }

                        $actividadId = $porNombre[$clave];
                    }

                    DB::table('asignacion_horas')
                        ->where('id', $fila->id)
                        ->update(['actividad_id' => $actividadId]);
                }
            });

        if (DB::table('asignacion_horas')->whereNull('actividad_id')->exists()) {
            throw new RuntimeException('No se pudo asignar una actividad a todas las asignaciones existentes.');
        }
    }

    public function down(): void
    {
        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->dropForeign(['actividad_id']);
            $table->dropColumn('actividad_id');
        });
    }

    private function crearActividad(string $codigo, string $nombre, string $tipoCodigo, $tipos): int
    {
        $ahora = now();

        return DB::table('actividades')->insertGetId([
            'tipo_actividad_id' => $tipos[$tipoCodigo] ?? $tipos['otra'],
            'codigo' => $codigo,
            'nombre' => $nombre,
            'establecimiento_id' => null,
            'activo' => true,
            'created_at' => $ahora,
            'updated_at' => $ahora,
        ]);
    }

    private function codigoUnico(string $nombre, array &$usados): string
    {
        $base = Str::upper(Str::limit(Str::slug($nombre, '-'), 30, ''));

        if ($base === '') {
            $base = 'ACTIVIDAD';
        }

        $codigo = $base;
        $contador = 2;

        while (in_array($codigo, $usados, true)) {
            $sufijo = '-' . $contador++;
            $codigo = Str::limit($base, 30 - strlen($sufijo), '') . $sufijo;
        }

        $usados[] = $codigo;

        return $codigo;
    }

    private function tipoPara(string $nombre): string
    {
        $normalizado = $this->normalizar($nombre);

        return match (true) {
            str_contains($normalizado, 'medic') => 'consulta_medica',
            str_contains($normalizado, 'capacit') => 'capacitacion',
            str_contains($normalizado, 'taller'),
            str_contains($normalizado, 'educacion') => 'taller',
            str_contains($normalizado, 'proced') => 'procedimiento',
            str_contains($normalizado, 'control'),
            str_contains($normalizado, 'empam'),
            str_contains($normalizado, 'pap'),
            str_contains($normalizado, 'vacun'),
            str_contains($normalizado, 'prevent') => 'prestacion_preventiva',
            str_contains($normalizado, 'consulta'),
            str_contains($normalizado, 'mental') => 'consulta_profesional',
            default => 'otra',
        };
    }

    private function normalizar(string $nombre): string
    {
        return Str::lower(Str::ascii(trim($nombre)));
    }
};
