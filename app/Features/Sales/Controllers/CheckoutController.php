<?php

namespace App\Features\Sales\Controllers;

use App\Features\Sales\Models\Order;
use App\Features\Sales\Services\CheckoutService;
use App\Features\Realtime\Events\PaymentCompleted;
use App\Features\Realtime\Events\PaymentInitiated;
use App\Features\Realtime\Events\PaymentUpdated;
use App\Http\Requests\Cashier\CompletePaymentRequest;
use App\Http\Requests\Cashier\InitiatePaymentRequest;
use App\Http\Requests\Cashier\UpdatePaymentAmountRequest;
use Illuminate\Http\JsonResponse;

class CheckoutController extends BaseSalesController
{
    public function __construct(
        private \App\Features\Sales\Services\CartService $cartService,
        private CheckoutService $checkoutService
    ) {}

    public function initiatePayment(InitiatePaymentRequest $request): JsonResponse
    {
        $terminal = $this->getTerminal();
        $cart = $this->cartService->getCartForTerminal($terminal);

        if ($cart->items()->count() === 0) {
            return response()->json(['error' => 'Cart is empty.'], 422);
        }

        $order = $this->checkoutService->createOrderFromCart($cart);

        broadcast(new PaymentInitiated(
            $terminal->id,
            $request->payment_method,
            $order->id,
            $order->grand_total,
            $order->invoice_number
        ))->toOthers();

        return response()->json([
            'message' => 'Payment initiated.',
            'order' => $order
        ]);
    }

    public function completePayment(CompletePaymentRequest $request): JsonResponse
    {
        $order = Order::findOrFail($request->order_id);

        if ($order->status === 'paid') {
            return response()->json(['error' => 'Order is already paid.'], 422);
        }

        if ($request->payment_method === 'cash' && $request->amount_paid < $order->grand_total) {
            return response()->json(['error' => 'Amount paid is insufficient.'], 422);
        }

        $terminal = $this->getTerminal();
        $payment = $this->checkoutService->processPayment($order, $request->payment_method, $request->amount_paid);

        broadcast(new PaymentCompleted($terminal->id, $order, $payment))->toOthers();

        return response()->json([
            'message' => 'Payment completed successfully.',
            'order' => $order->load('items.product'),
            'payment' => $payment
        ]);
    }

    public function updatePaymentAmount(UpdatePaymentAmountRequest $request): JsonResponse
    {
        $order = Order::findOrFail($request->order_id);
        $amountPaid = (float) $request->amount_paid;
        $changeAmount = max(0.00, $amountPaid - $order->grand_total);

        $terminal = $this->getTerminal();

        broadcast(new PaymentUpdated(
            $terminal->id,
            'cash',
            $amountPaid,
            $changeAmount,
            $order->grand_total
        ))->toOthers();

        return response()->json([
            'message' => 'Payment amount updated.',
            'amount_paid' => $amountPaid,
            'change_amount' => $changeAmount
        ]);
    }
}
