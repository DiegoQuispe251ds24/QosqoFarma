<?php

namespace Database\Factories;

use App\Models\Medicamento;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends Factory<Medicamento>
 */
class MedicamentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'codigo_digemid'     => 'DIG-' . fake()->unique()->numerify('######'),
        'nombre_generico'    => fake()->randomElement(['Paracetamol', 'Ibuprofeno', 'Amoxicilina', 'Omeprazol', 'Loratadina', 'Metformina']),
        'nombre_comercial'   => fake()->word(),
        'forma_farmaceutica' => fake()->randomElement(['Tableta', 'Cápsula', 'Jarabe', 'Suspensión', 'Crema']),
        'concentracion'      => fake()->randomElement(['500 mg', '400 mg', '20 mg', '10 mg', '250 mg/5 mL']),
        'requiere_receta'    => fake()->boolean(30),
    ];
}
}
