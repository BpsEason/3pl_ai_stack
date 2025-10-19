<?php

namespace App\Listeners;

use App\Events\AIInferenceFailed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Stancl\Tenancy\Features\TenantConfig;

class LogAIInferenceFailure implements ShouldQueue
{
    public $queue = 'high';

    public function handle(AIInferenceFailed $event): void
    {
        // 為了記錄 Log，這裡必須手動初始化租戶
        // Tenancy::initializeById($event->tenantId);

        Log::error("AI_INFERENCE_FAILED", [
            'tenant_id' => $event->tenantId,
            'feature' => $event->feature,
            'target_id' => $event->targetId,
            'error_code' => $event->errorCode,
            'message' => "AI service call failed for {$event->feature} with status code {$event->errorCode}."
        ]);
        
        // Tenancy::end();
    }
}
