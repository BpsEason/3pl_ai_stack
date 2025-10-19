<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

// V2 AI 強化與資料治理事件
use App\Events\AIInferenceFailed;
use App\Listeners\LogAIInferenceFailure;

// V1/V2 核心 WMS 事件
use App\Events\ShipmentCreated;
use App\Listeners\HandleShipmentCreated;
use App\Events\OrderPickingOptimized;
// use App\Listeners\LogPickingOptimized; // 可選：未來增加的監聽器

class EventServiceProvider extends ServiceProvider
{
    /**
     * 應用程式的事件監聽器映射。
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        // --- V2 AI 監控與治理 ---
        AIInferenceFailed::class => [
            LogAIInferenceFailure::class,
        ],

        // --- V1 核心 WMS/OMS 流程 ---
        ShipmentCreated::class => [
            HandleShipmentCreated::class, // 派發 SendWebhookNotification Job
        ],
        
        OrderPickingOptimized::class => [
            // LogPickingOptimized::class, // 例如：記錄優化結果或通知覆核人員
        ],
    ];

    /**
     * 註冊任何其他事件。
     */
    public function boot(): void
    {
        //
    }

    /**
     * 判斷事件或監聽器是否應自動發現。
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
