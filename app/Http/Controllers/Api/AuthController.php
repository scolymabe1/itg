<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterSellerRequest;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterSellerRequest $request): JsonResponse
    {
        $seller = Seller::create($request->validated());

        return response()->json($seller, JsonResponse::HTTP_CREATED);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $seller = Seller::query()->where('email', $validated['email'])->first();

        if ($seller === null || ! Hash::check($validated['password'], $seller->password)) {
            return response()->json(['message' => 'Неверные учётные данные'], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'token' => $seller->createToken('api-token')->plainTextToken,
            'seller' => $seller,
        ]);
    }
}
