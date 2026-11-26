<?php

namespace Database\Seeders;

use App\Models\categories;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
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
        ];

        foreach ($names as $name) {
            categories::query()->firstOrCreate(['name' => $name]);
        }
    }
}
