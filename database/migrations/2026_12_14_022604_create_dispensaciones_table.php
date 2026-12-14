<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispensaciones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 25)->unique();
            $table->foreignId('establecimiento_id')->constrained('establecimientos');
            $table->foreignId('user_id')->constrained('users');
            $table->string('paciente_dni', 15);
            $table->string('paciente_nombre', 150);
            $table->string('observaciones', 255)->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['establecimiento_id', 'created_at']);
            $table->index('paciente_dni');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispensaciones');
    }
};