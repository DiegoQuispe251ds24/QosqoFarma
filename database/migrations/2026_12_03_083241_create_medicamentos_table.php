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
    Schema::create('medicamentos', function (Blueprint $table) {
        $table->id();
        $table->string('codigo_digemid', 20)->unique();
        $table->string('nombre_generico', 120);
        $table->string('nombre_comercial', 120)->nullable();
        $table->string('forma_farmaceutica', 60);
        $table->string('concentracion', 50);
        $table->boolean('requiere_receta')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};
