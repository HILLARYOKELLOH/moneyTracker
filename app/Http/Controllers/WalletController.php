<?php
// WalletController: handles wallet creation and retrieval

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\User;
use App\Http\Requests\StoreWalletRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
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
                    new OA\Property(property: "description", type: "string", example: "My wallet")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Wallet created successfully"
            ),
            new OA\Response(
                response: 404,
                description: "User not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "User not found")
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Validation error",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string"),
                        new OA\Property(property: "errors", type: "object")
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: "Internal server error",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string")
                    ]
                )
            )
        ]
    )]
    public function store(StoreWalletRequest $request): JsonResponse
    {
        try {
            // Check if the user exists
            $user = User::findOrFail($request->user_id);

            $wallet = Wallet::create($request->validated());

            return response()->json([
                'message' => 'Wallet created successfully',
                'data' => $wallet
            ], 201);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to create wallet',
                'error' => $e->getMessage()
            ], 500);
        }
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
            new OA\Response(
                response: 200,
                description: "Wallet retrieved successfully"
            ),
            new OA\Response(
                response: 404,
                description: "Wallet not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Wallet not found")
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: "Internal server error"
            )
        ]
    )]
    public function show($id): JsonResponse
    {
        try {
            $wallet = Wallet::with('transactions')->findOrFail($id);

            return response()->json([
                'data' => [
                    'id' => $wallet->id,
                    'name' => $wallet->name,
                    'currency' => $wallet->currency,
                    'balance' => $wallet->balance,
                    'transactions' => $wallet->transactions
                ]
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Wallet not found'
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve wallet',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}