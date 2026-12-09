<?php

namespace Database\Factories;

use App\Models\Establecimiento;
use App\Models\Ubigeo;
use Illuminate\Database\Eloquent\Factories\Factory;

class EstablecimientoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo'         => fake()->unique()->numerify('0000####'),
            'nombre'         => 'C.S. ' . fake()->unique()->city(),
            'distrito_id'    => Ubigeo::inRandomOrder()->value('id') ?? Ubigeo::factory(),
            'nivel_atencion' => fake()->randomElement(Establecimiento::NIVELES_ATENCION),
            'lat'            => fake()->latitude(-13.60, -13.45),
            'lng'            => fake()->longitude(-72.05, -71.85),
            'activo'         => true,
        ];
    }
}