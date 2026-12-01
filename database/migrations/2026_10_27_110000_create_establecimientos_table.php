<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // La tabla existe en instalaciones históricas creadas a mano y debe
        // existir antes de actividades.establecimiento_id en una BD vacía.
        if (Schema::hasTable('establecimientos')) {
            return;
        }

        Schema::create('establecimientos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // No se elimina: hay datos y dependencias que pueden existir sin esta migración.
    }
};
