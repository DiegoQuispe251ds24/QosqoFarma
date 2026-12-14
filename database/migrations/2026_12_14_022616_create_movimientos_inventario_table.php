<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventario_id')->constrained('inventarios');
            $table->foreignId('establecimiento_id')->constrained('establecimientos');
            $table->foreignId('medicamento_id')->constrained('medicamentos');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('dispensacion_id')->nullable()->constrained('dispensaciones');
            $table->enum('tipo', [
                'entrada',
                'salida_dispensacion',
                'ajuste_positivo',
                'ajuste_negativo',
                'baja',
            ]);
            $table->unsignedInteger('cantidad');
            $table->unsignedInteger('stock_anterior');
            $table->unsignedInteger('stock_nuevo');
            $table->string('motivo', 255)->nullable();
            $table->timestamps();

            $table->index(['establecimiento_id', 'created_at']);
            $table->index(['inventario_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};