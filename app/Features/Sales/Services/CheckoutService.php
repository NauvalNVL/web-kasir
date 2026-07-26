<?php

namespace App\Features\Sales\Services;

use App\Features\Sales\Models\Cart;
use App\Features\Sales\Models\Order;
use App\Features\Sales\Models\OrderItem;
use App\Features\Sales\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    /**
     * Create a pending order from the terminal's active cart.
     */
    public function createOrderFromCart(Cart $cart): Order
    {
        return DB::transaction(function () use ($cart) {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'terminal_id'    => $cart->terminal_id,
                'invoice_number' => $invoiceNumber,
                'subtotal'       => $cart->subtotal,
                'discount'       => $cart->discount,
                'tax'            => $cart->tax,
                'grand_total'    => $cart->grand_total,
                'status'         => 'pending'
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'menu_id' => $item->menu_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                    'subtotal'   => $item->subtotal
                ]);
            }

            return $order;
        });
    }

    /**
     * Complete a payment and finalise the order.
     */
    public function processPayment(Order $order, string $method, float $amountPaid): Payment
    {
        return DB::transaction(function () use ($order, $method, $amountPaid) {
            $changeAmount = 0.00;
            if ($method === 'cash') {
                $changeAmount = max(0.00, $amountPaid - $order->grand_total);
            } else {
                $amountPaid = $order->grand_total;
            }

            $paymentNumber = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $payment = Payment::create([
                'order_id'       => $order->id,
                'payment_method' => $method,
                'amount_paid'    => $amountPaid,
                'change_amount'  => $changeAmount,
                'payment_number' => $paymentNumber,
                'amount'         => $amountPaid,
                'status'         => 'completed'
            ]);

            $order->update(['status' => 'paid']);

            foreach ($order->load('items.product')->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->decrement('stock', $item->quantity);
                }
            }

            $cart = Cart::where('terminal_id', $order->terminal_id)->first();
            if ($cart) {
                $cart->items()->delete();
                $cart->update([
                    'subtotal'    => 0.00,
                    'discount'    => 0.00,
                    'tax'         => 0.00,
                    'grand_total' => 0.00
                ]);
            }

            return $payment;
        });
    }
}
