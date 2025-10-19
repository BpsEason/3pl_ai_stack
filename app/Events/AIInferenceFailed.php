<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AIInferenceFailed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $tenantId;
    public $feature;
    public $targetId;
    public $errorCode;

    public function __construct(string $tenantId, string $feature, string $targetId, int $errorCode)
    {
        $this->tenantId = $tenantId;
        $this->feature = $feature;
        $this->targetId = $targetId;
        $this->errorCode = $errorCode;
    }
}
