<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Stancl\Tenancy\Concerns\TenantAwareJob;

class SendWebhookNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $shipmentId;
    public $eventType;

    public function __construct(string $shipmentId, string $eventType)
    {
        $this->shipmentId = $shipmentId;
        $this->eventType = $eventType;
    }

    public function handle(): void
    {
        // 假設租戶配置中儲存了 Webhook URL
        $webhookUrl = tenant('data')['webhook_url'] ?? 'https://default-webhook.com/notify'; 

        try {
            Http::post($webhookUrl, [
                'tenant_id' => tenant('id'),
                'event' => $this->eventType,
                'data' => [
                    'shipment_id' => $this->shipmentId,
                    'status' => 'success',
                ],
            ])->throw();
        } catch (\Exception $e) {
            // 記錄失敗，可以重試或發送警報
            \Log::error("Webhook notification failed for shipment {$this->shipmentId}: " . $e->getMessage());
        }
    }
}
