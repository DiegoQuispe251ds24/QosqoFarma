<?php

namespace Database\Seeders;

use App\Models\Establecimiento;
use App\Models\Ubigeo;
use Illuminate\Database\Seeder;

class EstablecimientoSeeder extends Seeder
{
    public function run(): void
    {
        $wanchaq = Ubigeo::where('codigo', '080108')->first();
        $cusco   = Ubigeo::where('codigo', '080101')->first();

        Establecimiento::create([
            'codigo'         => '00002323',
            'nombre'         => 'Hospital Regional del Cusco',
            'distrito_id'    => $wanchaq->id,
            'nivel_atencion' => 'III-1',
            'lat'            => -13.5226400,
            'lng'            => -71.9673400,
            'activo'         => true,
        ]);

        Establecimiento::create([
            'codigo'         => '00002325',
            'nombre'         => 'C.S. Siete Cuartones',
            'distrito_id'    => $cusco->id,
            'nivel_atencion' => 'I-3',
            'lat'            => -13.5150000,
            'lng'            => -71.9810000,
            'activo'         => true,
        ]);

        Establecimiento::create([
            'codigo'         => '00002399',
            'nombre'         => 'Puesto de Salud Inactivo Demo',
            'distrito_id'    => $cusco->id,
            'nivel_atencion' => 'I-1',
            'activo'         => false,
        ]);
    }
}