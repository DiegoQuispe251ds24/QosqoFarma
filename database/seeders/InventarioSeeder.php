<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Establecimiento;
use App\Models\Medicamento;
use App\Models\Inventario;

class InventarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $locales = Establecimiento::where('activo', true)->get();
    $medicamentos = Medicamento::all();

    foreach ($locales as $local) {
        foreach ($medicamentos->random(10) as $med) {
            Inventario::factory()->create([
                'establecimiento_id' => $local->id,
                'medicamento_id'     => $med->id,
            ]);
        }
    }
}
}
