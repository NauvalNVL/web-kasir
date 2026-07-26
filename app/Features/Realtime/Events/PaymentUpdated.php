<?php

namespace App\Features\Realtime\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $terminalId;
    public $paymentMethod;
    public $amountPaid;
    public $changeAmount;
    public $grandTotal;

    public function __construct(int $terminalId, string $paymentMethod, float $amountPaid, ?float $changeAmount, float $grandTotal)
    {
        $this->terminalId = $terminalId;
        $this->paymentMethod = $paymentMethod;
        $this->amountPaid = $amountPaid;
        $this->changeAmount = $changeAmount ?? 0.00;
        $this->grandTotal = $grandTotal;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('terminal.' . $this->terminalId),
        ];
    }
}
