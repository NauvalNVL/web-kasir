<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddTransactionItemOptionsRequest;
use App\Http\Requests\AddTransactionItemRequest;
use App\Http\Requests\ApplyDiscountRequest;
use App\Http\Requests\CompleteTransactionRequest;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionItemQuantityRequest;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService) {}

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = $this->transactionService->createTransaction($request->validated());

        return response()->json([
            'message' => 'Transaction created successfully.',
            'transaction' => $transaction->load('items')
        ], 201);
    }

    public function addItem(AddTransactionItemRequest $request, Transaction $transaction): JsonResponse
    {
        $menu = Menu::findOrFail($request->menu_id);
        $item = $this->transactionService->addItem(
            $transaction,
            $menu,
            $request->quantity,
            $request->note,
            $request->options ?? []
        );

        return response()->json([
            'message' => 'Item added to transaction.',
            'item' => $item->load('options'),
            'transaction' => $transaction->load('items')
        ]);
    }

    public function updateItemQuantity(UpdateTransactionItemQuantityRequest $request, TransactionItem $item): JsonResponse
    {
        $item = $this->transactionService->updateItemQuantity($item, $request->quantity);

        return response()->json([
            'message' => 'Item quantity updated.',
            'item' => $item,
            'transaction' => $item->transaction->load('items')
        ]);
    }

    public function deleteItem(TransactionItem $item): JsonResponse
    {
        $this->transactionService->deleteItem($item);

        return response()->json([
            'message' => 'Item deleted from transaction.',
            'transaction' => $item->transaction->load('items')
        ]);
    }

    public function addOptions(AddTransactionItemOptionsRequest $request, TransactionItem $item): JsonResponse
    {
        $this->transactionService->addItemOptions($item, $request->options);

        return response()->json([
            'message' => 'Options added to item.',
            'item' => $item->load('options'),
            'transaction' => $item->transaction->load('items')
        ]);
    }

    public function applyDiscount(ApplyDiscountRequest $request, Transaction $transaction): JsonResponse
    {
        $transaction = $this->transactionService->applyDiscount($transaction, $request->discount_amount);

        return response()->json([
            'message' => 'Discount applied.',
            'transaction' => $transaction->load('items')
        ]);
    }

    public function complete(CompleteTransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $transaction = $this->transactionService->completeTransaction($transaction, $request->paid_amount);

        return response()->json([
            'message' => 'Transaction completed.',
            'transaction' => $transaction->load('items', 'payments')
        ]);
    }

    public function cancel(Transaction $transaction): JsonResponse
    {
        $transaction = $this->transactionService->cancelTransaction($transaction);

        return response()->json([
            'message' => 'Transaction cancelled.',
            'transaction' => $transaction->load('items')
        ]);
    }

    public function show(Transaction $transaction): JsonResponse
    {
        return response()->json([
            'transaction' => $transaction->load('items.options', 'payments')
        ]);
    }
}
