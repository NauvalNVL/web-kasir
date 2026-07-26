<?php

namespace App\Features\Sales\Services;

use App\Features\Terminal\Models\Terminal;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Features\Sales\Models\Cart;
use App\Features\Sales\Models\CartItem;
use App\Features\Sales\Concerns\CalculatesTotals;
use Illuminate\Support\Facades\DB;

class CartService
{
    use CalculatesTotals;

    public function getCartForTerminal(Terminal $terminal): Cart
    {
        return Cart::firstOrCreate(
            ['terminal_id' => $terminal->id],
            [
                'subtotal'    => 0.00,
                'discount'    => 0.00,
                'tax'         => 0.00,
                'grand_total' => 0.00
            ]
        );
    }

    public function addItem(Terminal $terminal, Menu $menu, int $quantity = 1, ?string $note = null, array $options = []): CartItem
    {
        return DB::transaction(function () use ($terminal, $menu, $quantity, $note, $options) {
            $cart = $this->getCartForTerminal($terminal);

            $cartItem = $cart->items()->where('menu_id', $menu->id)->first();

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                if ($note) {
                    $cartItem->note = $note;
                }
                $cartItem->save();
            } else {
                $cartItem = $cart->items()->create([
                    'menu_id'    => $menu->id,
                    'quantity'   => $quantity,
                    'price'      => $menu->price,
                    'discount'   => 0.00,
                    'subtotal'   => $menu->price * $quantity,
                    'note'       => $note
                ]);
            }

            if (!empty($options)) {
                $this->syncItemOptions($cartItem, $options);
            }

            $this->recalculateCart($cart);

            return $cartItem;
        });
    }

    public function updateItem(CartItem $item, int $quantity, float $discount = 0.00, ?string $note = null, array $options = []): CartItem
    {
        return DB::transaction(function () use ($item, $quantity, $discount, $note, $options) {
            $item->quantity = $quantity;
            $item->discount = $discount;
            if ($note !== null) {
                $item->note = $note;
            }
            $item->save();

            if (!empty($options)) {
                $this->syncItemOptions($item, $options);
            }

            $this->recalculateCart($item->cart);

            return $item;
        });
    }

    public function updateItemOptions(CartItem $item, array $options): CartItem
    {
        return DB::transaction(function () use ($item, $options) {
            $this->syncItemOptions($item, $options);
            $this->recalculateCart($item->cart);

            return $item;
        });
    }

    public function removeItem(CartItem $item): void
    {
        DB::transaction(function () use ($item) {
            $cart = $item->cart;
            $item->delete();
            $this->recalculateCart($cart);
        });
    }

    public function clearCart(Terminal $terminal): void
    {
        DB::transaction(function () use ($terminal) {
            $cart = $this->getCartForTerminal($terminal);
            $cart->items()->delete();
            $this->recalculateCart($cart);
        });
    }

    protected function syncItemOptions(CartItem $item, array $options): void
    {
        $syncData = [];
        
        foreach ($options as $option) {
            $menuOption = MenuOption::find($option['id']);
            if ($menuOption) {
                $syncData[$menuOption->id] = [
                    'price' => $menuOption->price,
                    'quantity' => $option['quantity'] ?? 1
                ];
            }
        }
        
        $item->options()->sync($syncData);
    }

    public function recalculateCart(Cart $cart): void
    {
        $cart->load('items.menu', 'items.options');

        $subtotal = 0.00;
        $discount = 0.00;

        foreach ($cart->items as $item) {
            $itemSubtotal = $item->price * $item->quantity;
            
            foreach ($item->options as $option) {
                $itemSubtotal += $option->pivot->price * $option->pivot->quantity;
            }
            
            $subtotal += $itemSubtotal;
            $discount += $item->discount * $item->quantity;
        }

        $taxableAmount = max(0.00, $subtotal - $discount);
        $tax = $this->calculateTax($taxableAmount);
        $grandTotal = $taxableAmount + $tax;

        $cart->update([
            'subtotal'    => $subtotal,
            'discount'    => $discount,
            'tax'         => $tax,
            'grand_total' => $grandTotal
        ]);
    }
}
