<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de la bitácora: guarda cada acción que se hace en el sistema
     * (quién la hizo, qué hizo, en qué módulo, qué cambió y cuándo).
     */
    public function up(): void
    {
        Schema::create('bitacoras', function (Blueprint $table) {
            $table->id();

            // Usuario que hizo la acción (null si no se sabe, ej. intento de login fallido)
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->string('accion', 50);     // Creación, Actualización, Eliminación, Inicio de sesión...
            $table->string('modulo', 60);     // Usuarios, Consultas, Asignación de horas, Sesión...
            $table->string('descripcion');    // Texto legible: "Creó al usuario Juan Pérez"
            $table->json('cambios')->nullable(); // Detalle campo por campo: antes / después
            $table->string('ip', 45)->nullable();

            $table->timestamps();

            $table->index(['modulo', 'accion']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacoras');
    }
};
