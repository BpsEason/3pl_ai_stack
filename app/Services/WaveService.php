<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Services\Features\FeatureExtractor;
use App\Models\AISuggestion;
use App\Events\AIInferenceFailed;
use Illuminate\Support\Str;

/**
 * 負責波次分群 AI 整合、特徵萃取與結果儲存。
 */
class WaveService
{
    protected $aiServiceUrl;
    protected $featureExtractor;

    public function __construct(FeatureExtractor $extractor)
    {
        $this->aiServiceUrl = env('AI_SERVICE_URL') . '/api/v1/wave_grouping';
        $this->featureExtractor = $extractor;
    }

    /**
     * 取得智能優化的波次分群
     * @param array $orderIds
     * @return AISuggestion
     */
    public function getWaveGrouping(array $orderIds): AISuggestion
    {
        // 1. 萃取特徵
        $features = $this->featureExtractor->extractWaveFeatures($orderIds);
        
        // 2. 呼叫 AI 服務
        try {
            $response = Http::timeout(env('AI_SERVICE_TIMEOUT', 15))->post($this->aiServiceUrl, $features);

            if ($response->successful()) {
                $aiData = $response->json();
            } else {
                 AIInferenceFailed::dispatch(tenant('id'), 'Wave Grouping', implode(',', $orderIds), $response->status());
                 $aiData = ['wave_groups' => ['W-Fallback' => $orderIds], 'total_reduction_percent' => 0, 'model_version' => 'fallback'];
            }
            
        } catch (\Exception $e) {
            AIInferenceFailed::dispatch(tenant('id'), 'Wave Grouping', implode(',', $orderIds), 500);
            $aiData = ['wave_groups' => ['W-Exception' => $orderIds], 'total_reduction_percent' => -1, 'model_version' => 'exception'];
        }
        
        // 3. 儲存 AI 建議結果
        $suggestion = AISuggestion::create([
            'id' => Str::uuid(),
            'feature_type' => 'WAVE',
            'model_version' => $aiData['model_version'] ?? 'v1.0.0',
            'target_ids' => $orderIds,
            'suggestion_data' => $aiData,
            'status' => 'pending_review',
        ]);
        
        // 4. 不強制觸發事件 (可選)

        return $suggestion;
    }
}
