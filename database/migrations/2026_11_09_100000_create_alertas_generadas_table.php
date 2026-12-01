<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertas_generadas', function (Blueprint $table) {
            $table->id();

            // Regla que originó la alerta (queda nula si la regla se elimina)
            $table->foreignId('regla_id')->nullable()->constrained('reglas_alerta')->nullOnDelete();

            $table->string('tipo', 50);
            $table->string('titulo');
            $table->string('mensaje', 500);

            // Clave única del aviso (tipo + período + sujeto) y registro de origen
            $table->string('referencia', 120);
            $table->string('referencia_tipo', 80)->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();

            $table->string('periodo', 7)->nullable();   // ej. 2026-10
            $table->decimal('valor', 6, 2)->nullable();  // brecha o cumplimiento medido
            $table->decimal('umbral', 6, 2)->nullable(); // umbral de la regla

            // Resultado del envío por correo
            $table->unsignedInteger('destinatarios')->default(0);
            $table->string('correo_estado', 20)->default('sin_correo'); // enviado, error, sin_configurar, sin_destinatarios
            $table->string('correo_detalle', 500)->nullable();

            $table->timestamps();

            $table->index(['tipo', 'created_at']);
            $table->index('referencia');
        });

        $ahora = now();

        $nuevas = [
            [
                'clave' => 'alertas_correo_activo',
                'valor' => '1',
                'descripcion' => 'Enviar las alertas generadas por correo electrónico',
            ],
            [
                'clave' => 'alertas_correo_destinatarios',
                'valor' => '',
                'descripcion' => 'Correos que reciben las alertas separados por coma (vacío: administradores activos)',
            ],
        ];

        foreach ($nuevas as $fila) {
            $existe = DB::table('configuraciones')->where('clave', $fila['clave'])->exists();

            if (!$existe) {
                DB::table('configuraciones')->insert($fila + [
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('alertas_generadas');

        DB::table('configuraciones')
            ->whereIn('clave', ['alertas_correo_activo', 'alertas_correo_destinatarios'])
            ->delete();
    }
};
