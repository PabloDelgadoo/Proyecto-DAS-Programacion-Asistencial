<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
    {
        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
        });

        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->dropUnique('asignacion_usuario_mes_unico');
        });

        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
        });

        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->unique(
                ['usuario_id', 'mes', 'anio'],
                'asignacion_usuario_mes_unico'
            );
        });

        Schema::table('asignacion_horas', function (Blueprint $table) {
            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->cascadeOnDelete();
        });
    }
};
