<?php
// WalletController: handles wallet creation and retrieval

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Http\Requests\StoreWalletRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class WalletController extends Controller
{
    #[OA\Post(
        path: "/api/wallets",
        summary: "Create wallet",
        tags: ["Wallets"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["user_id", "name"],
                properties: [
                    new OA\Property(property: "user_id", type: "integer", example: 1),
                    new OA\Property(property: "name", type: "string", example: "Personal"),
                    new OA\Property(property: "currency", type: "string", example: "KES"),
                    new OA\Property(property: "description", type: "string", example: "My wallet"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Wallet created successfully")
        ]
    )]
    public function store(StoreWalletRequest $request): JsonResponse
    {
        $wallet = Wallet::create($request->validated());
        return response()->json([
            'message' => 'Wallet created successfully',
            'data' => $wallet
        ], 201);
    }

    #[OA\Get(
        path: "/api/wallets/{id}",
        summary: "Get wallet with transactions",
        tags: ["Wallets"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "Wallet ID",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Wallet details")
        ]
    )]
    public function show(Wallet $wallet): JsonResponse
    {
        $wallet->load('transactions');
        return response()->json([
            'data' => [
                'id' => $wallet->id,
                'name' => $wallet->name,
                'currency' => $wallet->currency,
                'balance' => $wallet->balance,
                'transactions' => $wallet->transactions
            ]
        ]);
    }
}