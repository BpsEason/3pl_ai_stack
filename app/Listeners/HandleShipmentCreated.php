<?php

namespace App\Listeners;

use App\Events\ShipmentCreated;
use App\Jobs\SendWebhookNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class HandleShipmentCreated implements ShouldQueue
{
    public $queue = 'default';

    public function handle(ShipmentCreated $event): void
    {
        // 1. 執行後續的非同步任務，例如通知客戶或上游系統
        SendWebhookNotification::dispatch($event->shipmentId, 'SHIPMENT_SUCCESS')->onQueue('high');
        
        // 2. 更新訂單狀態等
        // Order::find($event->orderId)->update(['status' => 'shipped']);
    }
}
