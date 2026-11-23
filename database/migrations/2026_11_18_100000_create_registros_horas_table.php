<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registro diario de horas: cada fila es lo que un trabajador anotó
 * en una tarea en un día determinado. La suma de sus filas se refleja
 * en asignacion_horas.horas_ejecutadas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_horas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->foreignId('asignacion_hora_id')->constrained('asignacion_horas')->cascadeOnDelete();
            $table->date('fecha');
            $table->decimal('horas', 5, 2);
            $table->string('comentario', 255)->nullable();
            $table->timestamps();

            $table->index(['usuario_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_horas');
    }
};
