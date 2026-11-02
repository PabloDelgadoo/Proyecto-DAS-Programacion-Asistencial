<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('asignacion_horas')->whereNull('actividad_id')->exists()) {
            throw new RuntimeException('Existen asignaciones sin actividad; ejecuta primero la migración de actividad_id.');
        }

        $duplicadas = DB::table('asignacion_horas')
            ->select('usuario_id', 'actividad_id', 'mes', 'anio')
            ->groupBy('usuario_id', 'actividad_id', 'mes', 'anio')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicadas) {
            throw new RuntimeException('Existen asignaciones duplicadas por usuario, actividad y período.');
        }

        Schema::table('asignacion_horas', function (Blueprint $table) {
            $indices = collect(Schema::getIndexes('asignacion_horas'))->keyBy('name');

            if (!$indices->has('asignacion_usuario_actividad_periodo_unico')) {
                $table->unique(
                    ['usuario_id', 'actividad_id', 'mes', 'anio'],
                    'asignacion_usuario_actividad_periodo_unico'
                );
            }

            // El índice antiguo sostiene la FK de usuario_id; se elimina solo
            // después de que exista el nuevo índice que también la cubre.
            if ($indices->has('asignacion_usuario_mes_unico')) {
                $table->dropUnique('asignacion_usuario_mes_unico');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->dropUnique('asignacion_usuario_actividad_periodo_unico');
            $table->unique(['usuario_id', 'mes', 'anio'], 'asignacion_usuario_mes_unico');
        });
    }
};
