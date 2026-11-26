<?php

namespace Database\Seeders;

use App\Models\books;
use App\Models\categories;
use Illuminate\Database\Seeder;

class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            ['title' => 'Cien años de soledad', 'author' => 'Gabriel García Márquez', 'description' => 'La historia de la familia Buendía en Macondo.', 'published_year' => '1967', 'category' => 'Novelas'],
            ['title' => 'Don Quijote de la Mancha', 'author' => 'Miguel de Cervantes', 'description' => 'Las aventuras de un hidalgo que quiere ser caballero.', 'published_year' => '1605', 'category' => 'Novelas'],
            ['title' => 'El principito', 'author' => 'Antoine de Saint-Exupéry', 'description' => 'Un piloto conoce a un niño de otro planeta.', 'published_year' => '1943', 'category' => 'Infantil'],
            ['title' => 'Fundación', 'author' => 'Isaac Asimov', 'description' => 'El declive de un imperio galáctico.', 'published_year' => '1951', 'category' => 'Ciencia ficción'],
            ['title' => 'Veinte poemas de amor y una canción desesperada', 'author' => 'Pablo Neruda', 'description' => 'Poemas de amor y ausencia.', 'published_year' => '1924', 'category' => 'Poesía'],
            ['title' => 'Crónica de una muerte anunciada', 'author' => 'Gabriel García Márquez', 'description' => 'El relato de un crimen que todos esperaban.', 'published_year' => '1981', 'category' => 'Crónica'],
            ['title' => 'Historia de dos ciudades', 'author' => 'Charles Dickens', 'description' => 'Londres y París durante la Revolución francesa.', 'published_year' => '1859', 'category' => 'Historia'],
            ['title' => 'El aleph', 'author' => 'Jorge Luis Borges', 'description' => 'Cuentos sobre infinito, tiempo y laberintos.', 'published_year' => '1949', 'category' => 'Cuento'],
            ['title' => 'El señor de los anillos', 'author' => 'J. R. R. Tolkien', 'description' => 'La comunidad emprende el viaje para destruir el anillo.', 'published_year' => '1954', 'category' => 'Fantasía'],
            ['title' => 'La casa de Bernarda Alba', 'author' => 'Federico García Lorca', 'description' => 'Drama sobre autoridad y libertad.', 'published_year' => '1936', 'category' => 'Teatro'],
            ['title' => 'El nombre de la rosa', 'author' => 'Umberto Eco', 'description' => 'Una investigación en una abadía medieval.', 'published_year' => '1980', 'category' => 'Misterio'],
            ['title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'description' => 'Biografía del cofundador de Apple.', 'published_year' => '2011', 'category' => 'Biografía'],
        ];

        foreach ($books as $book) {
            $category = categories::query()->firstOrCreate([
                'name' => $book['category'],
            ]);

            books::query()->updateOrCreate(
                ['title' => $book['title']],
                [
                    'author' => $book['author'],
                    'description' => $book['description'],
                    'published_year' => $book['published_year'],
                    'category_id' => $category->id,
                ],
            );
        }
    }
}
