<?php

namespace Database\Factories;

use App\Models\Inventario;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Establecimiento;
use App\Models\Medicamento;

/**
 * @extends Factory<Inventario>
 */
class InventarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'establecimiento_id' => Establecimiento::factory(),
        'medicamento_id'     => Medicamento::factory(),
        'lote'               => 'L-' . fake()->unique()->bothify('??####'),
        'fecha_vencimiento'  => fake()->dateTimeBetween('+2 months', '+2 years')->format('Y-m-d'),
        'stock'              => fake()->numberBetween(10, 200),
        'precio_unitario'    => fake()->randomFloat(2, 1.50, 85.00),
        'estado'             => 'disponible',
    ];
}
}
