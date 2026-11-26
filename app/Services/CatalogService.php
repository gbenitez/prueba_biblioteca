<?php

namespace App\Services;

use App\Exceptions\BookNotFoundException;
use App\Exceptions\CategoryHasBooksException;
use App\Exceptions\CategoryNotFoundException;
use App\Models\books;
use App\Models\categories;

class CatalogService
{
    public function deleteBook(int $id): void
    {
        $book = books::query()->find($id);

        if ($book === null) {
            throw new BookNotFoundException('El libro no existe.');
        }

        $book->delete();
    }

    public function deleteCategory(int $id): void
    {
        $category = categories::query()->find($id);

        if ($category === null) {
            throw new CategoryNotFoundException('La categoría no existe.');
        }

        if ($category->books()->exists()) {
            throw new CategoryHasBooksException('No se puede eliminar la categoría porque tiene libros asociados.');
        }

        $category->delete();
    }
}
