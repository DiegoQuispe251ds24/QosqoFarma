<?php

namespace Database\Seeders;

use App\Models\Ubigeo;
use Illuminate\Database\Seeder;

class UbigeoSeeder extends Seeder
{
    public function run(): void
    {
        $cusco = Ubigeo::create([
            'codigo' => '080100',
            'nombre' => 'Cusco',
            'tipo'   => 'PROVINCIA',
        ]);

        $distritos = [
            ['codigo' => '080101', 'nombre' => 'Cusco'],
            ['codigo' => '080104', 'nombre' => 'San Jerónimo'],
            ['codigo' => '080105', 'nombre' => 'San Sebastián'],
            ['codigo' => '080106', 'nombre' => 'Santiago'],
            ['codigo' => '080108', 'nombre' => 'Wanchaq'],
        ];

        foreach ($distritos as $d) {
            Ubigeo::create([
                'codigo'   => $d['codigo'],
                'nombre'   => $d['nombre'],
                'tipo'     => 'DISTRITO',
                'padre_id' => $cusco->id,
            ]);
        }
    }
}