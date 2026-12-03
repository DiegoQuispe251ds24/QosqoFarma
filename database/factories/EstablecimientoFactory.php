<?php

namespace Database\Factories;

use App\Models\Ubigeo;
use App\Models\Establecimiento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Establecimiento>
 */
class EstablecimientoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'ubigeo_id' => Ubigeo::factory(),
        'ruc'       => fake()->unique()->numerify('20#########'),
        'nombre'    => 'Botica ' . fake()->company(),
        'direccion' => fake()->streetAddress() . ', Cusco',
        'activo'    => true,
    ];
}

public function inactivo(): static
{
    return $this->state(fn () => ['activo' => false]);
}
}
