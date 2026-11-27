<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nota opcional del bloque de agenda (por ejemplo, las indicaciones de
 * "Preparación box" que trae la planilla de la DAS).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('agendas', 'observacion')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->string('observacion', 255)->nullable()->after('cupos');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('agendas', 'observacion')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->dropColumn('observacion');
            });
        }
    }
};
