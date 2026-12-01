<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios', 'profesion')) {
                $table->string('profesion', 80)->nullable()->after('establecimiento_id');
            }

            if (!Schema::hasColumn('usuarios', 'especialidad')) {
                $table->string('especialidad', 100)->nullable()->after('profesion');
            }

            if (!Schema::hasColumn('usuarios', 'horas_semana')) {
                $table->unsignedTinyInteger('horas_semana')->nullable()->after('especialidad');
            }

            if (!Schema::hasColumn('usuarios', 'disponibilidad')) {
                $table->json('disponibilidad')->nullable()->after('horas_semana');
            }
        });
    }

    public function down(): void
    {
        // No se eliminan columnas con datos del catálogo profesional.
    }
};
