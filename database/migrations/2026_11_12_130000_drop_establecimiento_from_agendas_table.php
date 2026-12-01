<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('agendas', 'establecimiento_id')) {
            Schema::table('agendas', function (Blueprint $table) {
                // SQLite (usado en los tests) no soporta dropForeign por nombre.
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->dropForeign('agendas_establecimiento_id_foreign');
                }

                $table->dropColumn('establecimiento_id');
            });
        }
    }

    public function down(): void
    {
        // No se reagrega la columna: el campo establecimiento se eliminó del módulo.
    }
};
