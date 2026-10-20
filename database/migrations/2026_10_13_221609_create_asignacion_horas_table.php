<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asignacion_horas', function (Blueprint $table) {
    $table->id();

    $table->foreignId('usuario_id')
        ->constrained('usuarios')
        ->cascadeOnDelete();

    $table->unsignedInteger('mes');
    $table->unsignedInteger('anio');

    $table->decimal('horas_programadas', 8, 2);
    $table->decimal('horas_ejecutadas', 8, 2)->default(0);

    $table->date('fecha_limite');
    $table->timestamps();

    $table->unique(
        ['usuario_id', 'mes', 'anio'],
        'asignacion_usuario_mes_unico'
    );
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_horas');
    }
};
