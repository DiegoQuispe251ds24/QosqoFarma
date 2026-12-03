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
    Schema::create('inventarios', function (Blueprint $table) {
        $table->id();
        $table->foreignId('establecimiento_id')->constrained('establecimientos')->restrictOnDelete();
        $table->foreignId('medicamento_id')->constrained('medicamentos')->restrictOnDelete();
        $table->string('lote', 30);
        $table->date('fecha_vencimiento');
        $table->integer('stock')->default(0);
        $table->decimal('precio_unitario', 8, 2);
        $table->enum('estado', ['disponible', 'por_vencer', 'agotado', 'vencido'])->default('disponible');
        $table->timestamps();

        $table->unique(['establecimiento_id', 'medicamento_id', 'lote']);
        $table->index(['establecimiento_id', 'estado']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
