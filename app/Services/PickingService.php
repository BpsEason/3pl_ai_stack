<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Services\Features\FeatureExtractor;
use App\Models\AISuggestion;
use App\Events\AIInferenceFailed;
use App\Events\OrderPickingOptimized;
use Illuminate\Support\Str;

/**
 * 負責揀貨路徑 AI 整合、特徵萃取與結果儲存。
 */
class PickingService
{
    protected $aiServiceUrl;
    protected $featureExtractor;

    public function __construct(FeatureExtractor $extractor)
    {
        $this->aiServiceUrl = env('AI_SERVICE_URL') . '/api/v1/picking_optimization';
        $this->featureExtractor = $extractor;
    }

    /**
     * 取得智能優化的揀貨路徑
     * @param array $orderIds
     * @return AISuggestion
     */
    public function getOptimizedPath(array $orderIds): AISuggestion
    {
        // 1. 萃取特徵
        $features = $this->featureExtractor->extractPickingFeatures($orderIds);
        
        // 2. 呼叫 AI 服務
        try {
            $response = Http::timeout(env('AI_SERVICE_TIMEOUT', 15))->post($this->aiServiceUrl, $features);

            if ($response->successful()) {
                $aiData = $response->json();
            } else {
                 AIInferenceFailed::dispatch(tenant('id'), 'Picking Optimization', implode(',', $orderIds), $response->status());
                 $aiData = ['optimized_path' => ['Default Path'], 'estimated_time_seconds' => 999, 'model_version' => 'fallback'];
            }
            
        } catch (\Exception $e) {
            AIInferenceFailed::dispatch(tenant('id'), 'Picking Optimization', implode(',', $orderIds), 500);
            $aiData = ['optimized_path' => ['Exception Path'], 'estimated_time_seconds' => 9999, 'model_version' => 'exception'];
        }
        
        // 3. 儲存 AI 建議結果
        $suggestion = AISuggestion::create([
            'id' => Str::uuid(),
            'feature_type' => 'PICKING',
            'model_version' => $aiData['model_version'] ?? 'v1.0.0',
            'target_ids' => $orderIds,
            'suggestion_data' => $aiData,
            'status' => 'pending_review',
        ]);
        
        // 4. 觸發事件
        OrderPickingOptimized::dispatch($suggestion->id, $orderIds, $aiData);

        return $suggestion;
    }
}
