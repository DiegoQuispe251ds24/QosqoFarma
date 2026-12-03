<?php

namespace Database\Seeders;

use App\Models\Establecimiento;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $hRegional = Establecimiento::where('codigo', '00002323')->first();

        User::factory()->create([
            'name'               => 'Administrador QosqoFarma',
            'email'              => 'admin@qosqofarma.test',
            'rol'                => 'ADMIN_CENTRAL',
            'establecimiento_id' => null,
            'cmp_numero'         => null,
            'activo'             => true,
        ]);

        User::factory()->create([
            'name'               => 'QF. Rosa Huamán',
            'email'              => 'quimico@qosqofarma.test',
            'rol'                => 'QF',
            'establecimiento_id' => $hRegional->id,
            'cmp_numero'         => null,
            'activo'             => true,
        ]);

        User::factory()->create([
            'name'               => 'Dr. Carlos Quispe',
            'email'              => 'medico@qosqofarma.test',
            'rol'                => 'MEDICO',
            'establecimiento_id' => $hRegional->id,
            'cmp_numero'         => '065432',
            'activo'             => true,
        ]);
    }
}