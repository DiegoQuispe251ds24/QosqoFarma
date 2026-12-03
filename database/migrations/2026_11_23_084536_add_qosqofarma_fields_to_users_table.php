<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('rol', ['ADMIN_CENTRAL', 'QF', 'MEDICO'])->default('QF');
            $table->foreignId('establecimiento_id')->nullable()->constrained('establecimientos')->restrictOnDelete();
            $table->string('cmp_numero', 10)->nullable()->unique();
            $table->boolean('activo')->default(true);
        });

        DB::statement("
            ALTER TABLE users ADD CONSTRAINT ck_user_rol_alcance CHECK (
                (rol = 'ADMIN_CENTRAL' AND establecimiento_id IS NULL AND cmp_numero IS NULL) OR
                (rol = 'QF' AND establecimiento_id IS NOT NULL AND cmp_numero IS NULL) OR
                (rol = 'MEDICO' AND establecimiento_id IS NOT NULL AND cmp_numero IS NOT NULL)
            )
        ");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS ck_user_rol_alcance');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['establecimiento_id']);
            $table->dropColumn(['rol', 'establecimiento_id', 'cmp_numero', 'activo']);
        });
    }
};