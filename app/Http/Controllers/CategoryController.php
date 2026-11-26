<?php

namespace App\Http\Controllers;

use App\Exceptions\CategoryHasBooksException;
use App\Exceptions\CategoryNotFoundException;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\categories;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = categories::query()->orderBy('name')->get();

        return view('categorias', ['categories' => $categories]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        categories::query()->create($request->validated());

        return redirect()->route('categories.index');
    }

    public function destroy(Request $request, int $id, CatalogService $catalog): JsonResponse|RedirectResponse
    {
        try {
            $catalog->deleteCategory($id);
        } catch (CategoryNotFoundException $exception) {
            return $this->deletionFailed($request, $exception->getMessage(), 404);
        } catch (CategoryHasBooksException $exception) {
            return $this->deletionFailed($request, $exception->getMessage(), 409);
        }

        if ($request->expectsJson()) {
            return response()->json(null, 204);
        }

        return redirect()->route('categories.index');
    }

    private function deletionFailed(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()->route('categories.index')->withErrors(['category' => $message]);
    }
}
