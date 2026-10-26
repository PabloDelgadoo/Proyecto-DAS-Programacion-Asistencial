<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de notificaciones: avisos para el administrador
     * (tarea completada, tarea por vencer, tarea vencida).
     */
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();

            // A quién va dirigida la notificación (un administrador)
            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();

            $table->string('tipo', 30);        // completada, por_vencer, vencida
            $table->string('titulo');
            $table->string('mensaje');
            $table->string('url')->nullable(); // a dónde lleva al hacer clic

            // Registro que originó la notificación (ej. una asignación de horas)
            $table->string('referencia_tipo', 50)->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();

            $table->timestamp('leida_at')->nullable();
            $table->timestamps();

            $table->index(['usuario_id', 'leida_at']);
            $table->index(['referencia_tipo', 'referencia_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
