<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('usuarios', 'email')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->string('email')->nullable()->unique()->after('usuario');
            });
        }

        if (!Schema::hasColumn('usuarios', 'establecimiento_id')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->foreignId('establecimiento_id')
                    ->nullable()
                    ->after('establecimiento')
                    ->constrained('establecimientos')
                    ->nullOnDelete();
            });
        } elseif (!$this->tieneClaveForanea('usuarios', 'establecimiento_id')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->foreign('establecimiento_id')
                    ->references('id')
                    ->on('establecimientos')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        // No se eliminan columnas con datos: la instalación histórica las creó sin migración.
    }

    private function tieneClaveForanea(string $tabla, string $columna): bool
    {
        foreach (Schema::getForeignKeys($tabla) as $clave) {
            if (in_array($columna, $clave['columns'] ?? [], true)) {
                return true;
            }
        }

        return false;
    }
};
