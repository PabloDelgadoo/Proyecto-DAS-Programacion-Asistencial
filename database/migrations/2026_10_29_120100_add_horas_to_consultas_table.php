<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('consultas', 'horas_programadas')) {
            Schema::table('consultas', function (Blueprint $table) {
                $table->decimal('horas_programadas', 10, 2)->default(0)->after('realizadas');
            });
        }

        if (!Schema::hasColumn('consultas', 'horas_ejecutadas')) {
            Schema::table('consultas', function (Blueprint $table) {
                $table->decimal('horas_ejecutadas', 10, 2)->default(0)->after('horas_programadas');
            });
        }
    }

    public function down(): void
    {
        // No se eliminan columnas con datos: la instalación histórica las creó sin migración.
    }
};
