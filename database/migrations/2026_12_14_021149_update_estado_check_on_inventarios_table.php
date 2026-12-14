<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE inventarios DROP CONSTRAINT IF EXISTS inventarios_estado_check');
        DB::statement("ALTER TABLE inventarios ADD CONSTRAINT inventarios_estado_check CHECK (estado IN ('disponible', 'por_vencer', 'cuarentena', 'agotado', 'vencido', 'retirado'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE inventarios DROP CONSTRAINT IF EXISTS inventarios_estado_check');
        DB::statement("ALTER TABLE inventarios ADD CONSTRAINT inventarios_estado_check CHECK (estado IN ('disponible', 'por_vencer', 'cuarentena', 'agotado', 'vencido'))");
    }
};