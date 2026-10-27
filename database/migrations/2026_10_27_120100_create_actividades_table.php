<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_actividad_id')
                ->constrained('tipos_actividad')
                ->restrictOnDelete();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 120)->unique();
            $table->foreignId('establecimiento_id')
                ->nullable()
                ->constrained('establecimientos')
                ->restrictOnDelete();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('tipo_actividad_id');
            $table->index('establecimiento_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
