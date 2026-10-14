<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
    {
         Schema::table('consultas', function (Blueprint $table) {
        $table->unsignedInteger('meta_mensual')->default(0)->after('nombre');
    });
}
public function down(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
        $table->dropColumn('meta_mensual');
        });
    }
};
