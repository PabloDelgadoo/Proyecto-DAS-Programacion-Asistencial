<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('agendas', 'fecha')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->date('fecha')->nullable()->after('mes');
            });
        }

        // La clave foránea de usuario_id necesita un índice propio antes de
        // soltar el único semanal.
        if (! Schema::hasIndex('agendas', 'agendas_usuario_periodo_fecha_index')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->index(['usuario_id', 'anio', 'mes', 'fecha'], 'agendas_usuario_periodo_fecha_index');
            });
        }

        // Dos fechas distintas del mismo mes pueden caer el mismo día de la
        // semana a la misma hora; el índice único semanal lo impediría.
        if (Schema::hasIndex('agendas', 'agendas_usuario_periodo_bloque_unique')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->dropUnique('agendas_usuario_periodo_bloque_unique');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasIndex('agendas', 'agendas_usuario_periodo_bloque_unique')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->unique(
                    ['usuario_id', 'anio', 'mes', 'dia_semana', 'hora_inicio'],
                    'agendas_usuario_periodo_bloque_unique'
                );
            });
        }

        if (Schema::hasIndex('agendas', 'agendas_usuario_periodo_fecha_index')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->dropIndex('agendas_usuario_periodo_fecha_index');
            });
        }

        if (Schema::hasColumn('agendas', 'fecha')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->dropColumn('fecha');
            });
        }
    }
};
