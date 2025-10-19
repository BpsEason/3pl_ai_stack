<?php

namespace App\Services;

use App\Services\ETAService;

/**
 * 負責承運商推薦與整合 ETA 預測。
 */
class ShippingService
{
    protected $etaService;

    public function __construct(ETAService $etaService)
    {
        $this->etaService = $etaService;
    }

    /**
     * 根據訂單特徵推薦承運商並預測 ETA
     * @param string $orderId
     * @return array
     */
    public function recommendCarrierAndPredictETA(string $orderId): array
    {
        // 1. 模擬承運商推薦邏輯 (基於成本、服務級別等)
        $recommendedCarrier = 'SF-Express';
        $shipmentId = 'SHP-' . uniqid();
        
        // 2. 準備 ETA 預測特徵 (實際應更複雜)
        $featureData = [
            'carrier_info' => ['name' => $recommendedCarrier, 'service_level' => 'Standard'],
        ];

        // 3. 呼叫 ETA 服務
        $etaResult = $this->etaService->predictETA($shipmentId, $featureData);

        return [
            'recommended_carrier' => $recommendedCarrier,
            'shipment_id' => $shipmentId,
            'eta_prediction' => $etaResult,
        ];
    }
}
