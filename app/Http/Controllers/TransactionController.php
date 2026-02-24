<?php
// TransactionController: handles adding transactions to wallets
namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Http\Requests\StoreTransactionRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class TransactionController extends Controller
{
    #[OA\Post(
        path: "/api/transactions",
        summary: "Add a transaction",
        tags: ["Transactions"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["wallet_id","amount","type"],
                properties: [
                    new OA\Property(property: "wallet_id", type: "integer", example: 1),
                    new OA\Property(property: "amount", type: "number", format: "float", example: 1000),
                    new OA\Property(property: "type", type: "string", enum: ["income","expense"], example: "income"),
                    new OA\Property(property: "reference", type: "string", example: "TRX12345"),
                    new OA\Property(property: "category", type: "string", example: "Salary"),
                    new OA\Property(property: "description", type: "string", example: "Monthly salary deposit"),
                    new OA\Property(property: "transaction_date", type: "string", format: "date", example: "2026-02-24")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Transaction created successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string"),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "id", type: "integer"),
                                new OA\Property(property: "wallet_id", type: "integer"),
                                new OA\Property(property: "amount", type: "number", format: "float"),
                                new OA\Property(property: "type", type: "string"),
                                new OA\Property(property: "reference", type: "string"),
                                new OA\Property(property: "category", type: "string"),
                                new OA\Property(property: "description", type: "string"),
                                new OA\Property(property: "transaction_date", type: "string", format: "date")
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Bad request (e.g., insufficient balance)",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "error", type: "string")
                    ]
                )
            )
        ]
    )]
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $wallet = \App\Models\Wallet::find($request->wallet_id);

        // Check if wallet exists
        if (!$wallet) {
            return response()->json(['error' => 'Wallet not found'], 404);
        }

        // Validate expense amount
        if ($request->type === 'expense' && $request->amount > $wallet->balance) {
            return response()->json(['error' => 'Insufficient wallet balance'], 400);
        }

        // Create transaction
        $transaction = Transaction::create($request->validated());

        // No need to manually update wallet balance if using dynamic balance getter
        // If using stored balance: update here

        return response()->json([
            'message' => 'Transaction created successfully',
            'data' => $transaction
        ], 201);
    }
}