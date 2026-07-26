<?php

namespace App\Services;

use App\Features\Sales\Concerns\CalculatesTotals;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TransactionItemOption;
use App\Models\Menu;
use App\Models\MenuOption;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionService
{
    use CalculatesTotals;

    public function createTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create([
                'transaction_number' => $this->generateTransactionNumber(),
                'user_id' => $data['user_id'] ?? auth()->id(),
                'status' => $data['status'] ?? 'pending',
                'type' => $data['type'] ?? 'sale',
                'customer_name' => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'customer_email' => $data['customer_email'] ?? null,
                'customer_address' => $data['customer_address'] ?? null,
                'subtotal' => 0.00,
                'tax' => 0.00,
                'discount' => 0.00,
                'total_amount' => 0.00,
                'paid_amount' => $data['paid_amount'] ?? 0.00,
                'change_amount' => 0.00,
                'notes' => $data['notes'] ?? null,
            ]);

            return $transaction;
        });
    }

    public function addItem(Transaction $transaction, Menu $menu, int $quantity = 1, ?string $note = null, array $options = []): TransactionItem
    {
        return DB::transaction(function () use ($transaction, $menu, $quantity, $note, $options) {
            $unitPrice = $menu->price;
            $subtotal = $unitPrice * $quantity;

            $item = $transaction->items()->create([
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'notes' => $note,
            ]);

            if (!empty($options)) {
                $this->addItemOptions($item, $options);
            }

            $this->recalculateTransaction($transaction);

            return $item;
        });
    }

    public function updateItemQuantity(TransactionItem $item, int $quantity): TransactionItem
    {
        return DB::transaction(function () use ($item, $quantity) {
            $item->quantity = $quantity;
            $item->subtotal = $item->unit_price * $quantity;
            $item->save();

            $this->recalculateTransaction($item->transaction);

            return $item;
        });
    }

    public function deleteItem(TransactionItem $item): void
    {
        DB::transaction(function () use ($item) {
            $transaction = $item->transaction;
            $item->delete();
            $this->recalculateTransaction($transaction);
        });
    }

    public function addItemOptions(TransactionItem $item, array $options): void
    {
        DB::transaction(function () use ($item, $options) {
            foreach ($options as $option) {
                $menuOption = MenuOption::find($option['id']);
                if ($menuOption) {
                    $item->options()->create([
                        'menu_option_id' => $menuOption->id,
                        'option_name' => $menuOption->name,
                        'option_price' => $menuOption->price * ($option['quantity'] ?? 1),
                    ]);
                }
            }

            $this->recalculateTransaction($item->transaction);
        });
    }

    public function applyDiscount(Transaction $transaction, float $discountAmount): Transaction
    {
        return DB::transaction(function () use ($transaction, $discountAmount) {
            $transaction->discount = $discountAmount;
            $transaction->save();
            $this->recalculateTransaction($transaction);
            return $transaction;
        });
    }

    public function recalculateTransaction(Transaction $transaction): void
    {
        $subtotal = $this->calculateSubtotal($transaction->load('items.options'));
        $tax = $this->calculateTax($subtotal - $transaction->discount);
        $totalAmount = max(0.00, $subtotal - $transaction->discount + $tax);
        $changeAmount = max(0.00, $transaction->paid_amount - $totalAmount);

        $transaction->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total_amount' => $totalAmount,
            'change_amount' => $changeAmount,
        ]);
    }

    public function completeTransaction(Transaction $transaction, float $paidAmount): Transaction
    {
        return DB::transaction(function () use ($transaction, $paidAmount) {
            $transaction->paid_amount = $paidAmount;
            $transaction->status = 'completed';
            $transaction->completed_at = now();
            $transaction->save();

            $this->recalculateTransaction($transaction);

            return $transaction;
        });
    }

    public function cancelTransaction(Transaction $transaction): Transaction
    {
        return DB::transaction(function () use ($transaction) {
            $transaction->status = 'cancelled';
            $transaction->cancelled_at = now();
            $transaction->save();

            return $transaction;
        });
    }

    protected function generateTransactionNumber(): string
    {
        $prefix = 'TRX';
        $date = now()->format('Ymd');
        
        $lastTransaction = Transaction::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->lockForUpdate()
            ->first();

        $sequence = $lastTransaction 
            ? (int) substr($lastTransaction->transaction_number, -4) + 1 
            : 1;

        return sprintf('%s%s%04d', $prefix, $date, $sequence);
    }
}
