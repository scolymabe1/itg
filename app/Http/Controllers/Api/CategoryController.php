<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $categories = Category::query()
            ->withCount('products')
            ->search($request->string('search')->toString())
            ->orderBy('name')
            ->paginate(10);

        return response()->json($categories);
    }

    public function show(Category $category): JsonResponse
    {
        return response()->json($category->loadCount('products'));
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = Category::uniqueSlug($data['name']);
        $category = Category::create($data);

        return response()->json($category, JsonResponse::HTTP_CREATED);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());

        return response()->json($category);
    }

    public function destroy(Category $category): JsonResponse
    {
        if ($category->products()->exists()) {
            return response()->json(['message' => 'Нельзя удалить категорию со связанными товарами'], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        $category->delete();

        return response()->json(status: JsonResponse::HTTP_NO_CONTENT);
    }
}
