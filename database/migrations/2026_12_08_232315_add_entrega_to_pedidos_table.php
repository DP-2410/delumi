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
    Schema::table('pedidos', function (Blueprint $table) {
        $table->string('telefono', 20)->nullable();
        $table->string('direccion')->nullable();
        $table->string('metodo_pago', 20)->default('contra_entrega');
        $table->string('estado_pago', 20)->default('pendiente');
        $table->text('notas')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('pedidos', function (Blueprint $table) {
        $table->dropColumn(['telefono', 'direccion', 'metodo_pago', 'estado_pago', 'notas']);
    });
}
};
