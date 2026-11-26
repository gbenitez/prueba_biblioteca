<?php

namespace Tests\Feature;

use App\Models\books;
use App\Models\categories;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterBooksByCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_filtra_la_lista_de_libros_por_categoria(): void
    {
        $novela = categories::query()->create(['name' => 'Novela']);
        $poesia = categories::query()->create(['name' => 'Poesía']);

        books::query()->create([
            'title' => 'Cien años de soledad',
            'author' => 'García Márquez',
            'description' => 'Novela',
            'published_year' => '1967',
            'category_id' => $novela->id,
        ]);

        books::query()->create([
            'title' => 'Veinte poemas de amor',
            'author' => 'Neruda',
            'description' => 'Poemas',
            'published_year' => '1924',
            'category_id' => $poesia->id,
        ]);

        $response = $this->get('/books?category='.$novela->id);

        $response->assertOk();
        $response->assertSee('Cien años de soledad');
        $response->assertDontSee('Veinte poemas de amor');
    }

    public function test_edita_un_libro_desde_el_formulario(): void
    {
        $category = categories::query()->create(['name' => 'Novela']);
        $book = books::query()->create([
            'title' => 'Cien años de soledad',
            'author' => 'Gabriel García Márquez',
            'description' => 'Macondo.',
            'published_year' => '1967',
            'category_id' => $category->id,
        ]);

        $form = $this->get('/books?editar='.$book->id);

        $form->assertOk();
        $form->assertSee('Guardar cambios');
        $form->assertSee('value="Cien años de soledad"', false);

        $update = $this->put('/books/'.$book->id, [
            'title' => 'Cien años de soledad (editado)',
            'author' => 'Gabriel García Márquez',
            'description' => 'Edición revisada.',
            'published_year' => 1967,
            'category_id' => $category->id,
        ]);

        $update->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Cien años de soledad (editado)',
            'description' => 'Edición revisada.',
        ]);
    }
}
