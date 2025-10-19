<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPickingOptimized
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $suggestionId;
    public $orderIds;
    public $aiResult;

    public function __construct(string $suggestionId, array $orderIds, array $aiResult)
    {
        $this->suggestionId = $suggestionId;
        $this->orderIds = $orderIds;
        $this->aiResult = $aiResult;
    }
}
