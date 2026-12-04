<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): mixed
    {
        $products = Product::query()->with(['seller:id,name,email', 'category:id,name,slug']);

        if ($request->filled('search')) {
            $products->search($request->input('search'));
        }

        if ($request->filled('category')) {
            $products->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->input('category'));
            });
        }

        if ($request->filled('status')) {
            $products->where('status', $request->input('status'));
        }

        if ($request->input('sort') === 'price_asc') {
            $products->orderBy('price');
        } elseif ($request->input('sort') === 'price_desc') {
            $products->orderByDesc('price');
        } else {
            $products->latest();
        }

        return ProductResource::collection($products->paginate(10));
    }

    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load(['seller:id,name,email', 'category:id,name,slug']));
    }

    public function store(StoreProductRequest $request): ProductResource
    {
        $product = $request->user()->products()->create($request->validated());

        return new ProductResource($product->load(['seller:id,name,email', 'category:id,name,slug']));
    }

    public function update(UpdateProductRequest $request, Product $product): ProductResource|JsonResponse
    {
        if ($product->seller_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Доступ запрещён',
                'code' => 'FORBIDDEN',
            ], JsonResponse::HTTP_FORBIDDEN);
        }

        $product->update($request->validated());

        return new ProductResource($product->load(['seller:id,name,email', 'category:id,name,slug']));
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        if ($product->seller_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Доступ запрещён',
                'code' => 'FORBIDDEN',
            ], JsonResponse::HTTP_FORBIDDEN);
        }

        $product->delete();

        return response()->json(status: JsonResponse::HTTP_NO_CONTENT);
    }
}
