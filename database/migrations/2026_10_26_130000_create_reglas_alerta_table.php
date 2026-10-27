<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reglas_alerta', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 50)->unique();
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('tipo', 50);
            $table->json('parametros')->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });

        $ahora = now();

        DB::table('reglas_alerta')->insert([
            [
                'clave' => 'tarea_por_vencer',
                'nombre' => 'Tarea por vencer',
                'descripcion' => 'Avisa cuando una tarea pendiente se acerca a su fecha límite.',
                'tipo' => 'por_vencer',
                'parametros' => json_encode(['dias' => 3]),
                'activa' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'clave' => 'tarea_vencida',
                'nombre' => 'Tarea vencida',
                'descripcion' => 'Avisa cuando una tarea no se completó y ya pasó su fecha límite.',
                'tipo' => 'vencida',
                'parametros' => json_encode([]),
                'activa' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'clave' => 'brecha_mensual',
                'nombre' => 'Brecha mensual por profesional',
                'descripcion' => 'Avisa cuando la brecha de horas de un profesional supera el umbral en el período evaluado.',
                'tipo' => 'brecha_mensual',
                'parametros' => json_encode(['umbral' => 20]),
                'activa' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'clave' => 'establecimiento_bajo',
                'nombre' => 'Establecimiento bajo el umbral',
                'descripcion' => 'Avisa cuando el cumplimiento agregado de un establecimiento queda bajo el umbral en el período evaluado.',
                'tipo' => 'establecimiento_bajo',
                'parametros' => json_encode(['umbral' => 50]),
                'activa' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'clave' => 'sin_ejecucion',
                'nombre' => 'Profesional sin horas ejecutadas',
                'descripcion' => 'Avisa cuando un profesional acumula varios meses cerrados con programación y cero horas ejecutadas.',
                'tipo' => 'sin_ejecucion',
                'parametros' => json_encode(['meses' => 2]),
                'activa' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('reglas_alerta');
    }
};
