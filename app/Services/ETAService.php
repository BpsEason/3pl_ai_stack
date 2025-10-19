<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Order;
use App\Events\AIInferenceFailed;

/**
 * 負責與 AI 服務溝通，進行 ETA 預測和承運商推薦。
 */
class ETAService
{
    protected $aiServiceUrl;

    public function __construct()
    {
        $this->aiServiceUrl = env('AI_SERVICE_URL') . '/api/v1/eta_prediction';
    }

    /**
     * 呼叫 AI 模型預測特定託運單的 ETA。
     * @param string $shipmentId
     * @param array $featureData
     * @return array
     */
    public function predictETA(string $shipmentId, array $featureData): array
    {
        try {
            $response = Http::timeout(env('AI_SERVICE_TIMEOUT', 15))->post($this->aiServiceUrl, [
                'tenant_id' => tenant('id'),
                'shipment_id' => $shipmentId,
                'carrier_info' => $featureData['carrier_info'] ?? [],
                'feature_data' => $featureData,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            // AI 推論失敗事件觸發
            AIInferenceFailed::dispatch(tenant('id'), 'ETA Prediction', $shipmentId, $response->status());
            
            return ['predicted_eta' => null, 'confidence_score' => 0, 'error' => 'AI 推論失敗'];
            
        } catch (\Exception $e) {
            AIInferenceFailed::dispatch(tenant('id'), 'ETA Prediction', $shipmentId, 500);
            return ['predicted_eta' => null, 'confidence_score' => 0, 'error' => $e->getMessage()];
        }
    }
}
