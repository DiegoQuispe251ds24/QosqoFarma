<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ubigeos', function (Blueprint $table) {
            $table->id();
            $table->char('codigo', 6)->unique();
            $table->string('nombre', 100);
            $table->enum('tipo', ['PROVINCIA', 'DISTRITO']);
            $table->foreignId('padre_id')->nullable()->constrained('ubigeos')->restrictOnDelete();
            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE ubigeos ADD CONSTRAINT ck_ubigeo_jerarquia CHECK (
                (tipo = 'PROVINCIA' AND padre_id IS NULL) OR
                (tipo = 'DISTRITO' AND padre_id IS NOT NULL)
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('ubigeos');
    }
};