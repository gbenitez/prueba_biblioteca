<?php

namespace Database\Factories;

use App\Models\categories;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<categories>
 */
class CategoriesFactory extends Factory
{
    protected $model = categories::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Novela',
                'Cuento',
                'Poesía',
                'Ensayo',
                'Historia',
                'Ciencia ficción',
                'Biografía',
                'Fantasía',
                'Misterio',
                'Infantil',
                'Teatro',
                'Crónica',
            ]),
        ];
    }
}
