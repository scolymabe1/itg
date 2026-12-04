<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;

class SellerController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Seller::query()
                ->withSum('products', 'price')
                ->orderBy('name')
                ->paginate(10),
        );
    }

    public function show(Seller $seller): JsonResponse
    {
        return response()->json($seller->loadSum('products', 'price'));
    }
}
