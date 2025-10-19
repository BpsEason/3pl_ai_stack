<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ShipmentCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $shipmentId;
    public $orderId;

    public function __construct(string $shipmentId, string $orderId)
    {
        $this->shipmentId = $shipmentId;
        $this->orderId = $orderId;
    }
}
