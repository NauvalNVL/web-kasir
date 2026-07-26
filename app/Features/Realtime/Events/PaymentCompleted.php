<?php

namespace App\Features\Realtime\Events;

use App\Features\Sales\Models\Order;
use App\Features\Sales\Models\Payment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentCompleted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $terminalId;
    public $order;
    public $payment;

    public function __construct(int $terminalId, Order $order, Payment $payment)
    {
        $this->terminalId = $terminalId;
        $this->order = $order->load('items.product');
        $this->payment = $payment;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('terminal.' . $this->terminalId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'order' => $this->order,
            'payment' => $this->payment
        ];
    }
}
