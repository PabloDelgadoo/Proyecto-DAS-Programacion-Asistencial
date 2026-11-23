<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('establecimientos', function (Blueprint $table) {
            if (!Schema::hasColumn('establecimientos', 'tipo_establecimiento_id')) {
                $table->foreignId('tipo_establecimiento_id')
                    ->nullable()
                    ->after('nombre')
                    ->constrained('tipos_establecimiento')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('establecimientos', 'codigo')) {
                $table->string('codigo', 30)->nullable()->unique()->after('tipo_establecimiento_id');
            }

            if (!Schema::hasColumn('establecimientos', 'comuna')) {
                $table->string('comuna', 80)->nullable()->after('codigo');
            }

            if (!Schema::hasColumn('establecimientos', 'direccion')) {
                $table->string('direccion', 120)->nullable()->after('comuna');
            }

            if (!Schema::hasColumn('establecimientos', 'activo')) {
                $table->boolean('activo')->default(true)->after('direccion');
            }
        });

        // Deduce el tipo de los establecimientos ya cargados a partir de su nombre.
        $patrones = [
            'cesfam' => 'CESFAM',
            'cecosf' => 'CECOSF',
            'laboratorio' => 'LABORATORIO',
            'uapo' => 'UAPO',
            'sar' => 'SAR',
            'posta' => 'POSTA',
            'dental' => 'DENTAL',
            'adri' => 'ADRI',
        ];

        foreach ($patrones as $codigo => $patron) {
            $tipoId = DB::table('tipos_establecimiento')->where('codigo', $codigo)->value('id');

            if (!$tipoId) {
                continue;
            }

            DB::table('establecimientos')
                ->whereNull('tipo_establecimiento_id')
                ->whereRaw('UPPER(nombre) LIKE ?', ['%' . $patron . '%'])
                ->update(['tipo_establecimiento_id' => $tipoId]);
        }
    }

    public function down(): void
    {
        // No se eliminan columnas con datos del catálogo de establecimientos.
    }
};
