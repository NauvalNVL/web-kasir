<?php

namespace App\Features\Realtime\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentInitiated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $terminalId;
    public $paymentMethod;
    public $orderId;
    public $grandTotal;
    public $invoiceNumber;
    public $qrisPayload;

    /**
     * Create a new event instance.
     */
    public function __construct(int $terminalId, string $paymentMethod, int $orderId, float $grandTotal, string $invoiceNumber, ?string $qrisPayload = null)
    {
        $this->terminalId = $terminalId;
        $this->paymentMethod = $paymentMethod;
        $this->orderId = $orderId;
        $this->grandTotal = $grandTotal;
        $this->invoiceNumber = $invoiceNumber;
        $this->qrisPayload = $qrisPayload ?? '00020101021226300016ID.CO.QRIS.WWW01189360099000000000002030005020125204581253033605802ID5914NVCoffee Shop6009Yogyakarta6105551826304A1B2';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('terminal.' . $this->terminalId),
        ];
    }
}
