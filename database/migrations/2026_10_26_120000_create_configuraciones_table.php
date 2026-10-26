<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique();
            $table->string('valor');
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });

        $ahora = now();

        DB::table('configuraciones')->insert([
            [
                'clave' => 'semaforo_umbral_amarillo',
                'valor' => '50',
                'descripcion' => 'Cumplimiento mínimo (%) para dejar de estar en rojo',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'clave' => 'semaforo_umbral_verde',
                'valor' => '80',
                'descripcion' => 'Cumplimiento (%) desde el cual el semáforo es verde',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
