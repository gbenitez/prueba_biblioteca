<?php

namespace App\Http\Controllers;

use App\Exceptions\BookNotFoundException;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\books;
use App\Models\categories;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $books = books::query()
            ->with('category')
            ->when(
                isset($validated['category']),
                fn ($query) => $query->where('category_id', $validated['category']),
            )
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($books);
        }

        $editing = $request->filled('editar')
            ? books::query()->find($request->integer('editar'))
            : null;

        return view('lista', [
            'books' => $books,
            'categories' => categories::query()->orderBy('name')->get(),
            'editing' => $editing,
        ]);
    }

    public function store(StoreBookRequest $request): JsonResponse|RedirectResponse
    {
        $book = books::query()->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json($book, 201);
        }

        return redirect()->route('books.index');
    }

    public function update(UpdateBookRequest $request, int $id): JsonResponse|RedirectResponse
    {
        $book = books::query()->findOrFail($id);
        $book->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json($book);
        }

        return redirect()->route('books.index');
    }

    public function destroy(Request $request, int $id, CatalogService $catalog): JsonResponse|RedirectResponse
    {
        try {
            $catalog->deleteBook($id);
        } catch (BookNotFoundException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 404);
            }

            return redirect()->route('books.index')->withErrors(['book' => $exception->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json(null, 204);
        }

        return redirect()->route('books.index');
    }
}
