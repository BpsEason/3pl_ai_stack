<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PickingService;
use App\Services\WaveService;
use App\Models\AISuggestion;
use App\Models\ReviewLog;
use Illuminate\Support\Str;

class PickingController extends Controller
{
    protected $pickingService;
    protected $waveService;

    public function __construct(PickingService $pService, WaveService $wService)
    {
        $this->pickingService = $pService;
        $this->waveService = $wService;
    }

    /**
     * [AI 輔助決策] 智能揀貨路徑優化
     */
    public function optimizePickingPath(Request $request)
    {
        $orderIds = $request->input('order_ids', []);
        
        // 呼叫 PickingService 執行 AI 推論與儲存建議
        $suggestion = $this->pickingService->getOptimizedPath($orderIds);

        return response()->json([
            'message' => 'Picking path optimized successfully.',
            'suggestion' => $suggestion
        ]);
    }

    /**
     * [AI 輔助決策] 智能波次分群建議
     */
    public function suggestWaveGrouping(Request $request)
    {
        $orderIds = $request->input('order_ids', []);
        
        // 呼叫 WaveService 執行 AI 推論與儲存建議
        $suggestion = $this->waveService->getWaveGrouping($orderIds);

        return response()->json([
            'message' => 'Wave grouping suggested successfully.',
            'suggestion' => $suggestion
        ]);
    }

    /**
     * [人機協作] 覆核 AI 建議 (ACCEPT/REJECT/MODIFY)
     */
    public function reviewAISuggestion(Request $request, $suggestionId)
    {
        $request->validate([
            'action' => 'required|in:ACCEPT,REJECT,MODIFY',
            'reason' => 'nullable|string|max:500',
            'reviewed_data' => 'required_if:action,MODIFY|nullable|array',
        ]);

        $suggestion = AISuggestion::where('id', $suggestionId)->firstOrFail();
        
        // 記錄覆核紀錄 (ReviewLog)
        ReviewLog::create([
            'id' => Str::uuid(),
            'ai_suggestion_id' => $suggestionId,
            'feature_type' => $suggestion->feature_type,
            'model_version' => $suggestion->model_version,
            'user_id' => $request->user()->id ?? null, // 假設有認證用戶
            'action' => $request->input('action'),
            'reason' => $request->input('reason'),
            'original_data' => $suggestion->suggestion_data,
            'reviewed_data' => $request->input('reviewed_data'),
        ]);

        // 更新 AISuggestion 狀態 (例如：已覆核)
        $suggestion->update(['status' => 'reviewed', 'is_accepted' => ($request->input('action') !== 'REJECT')]);

        return response()->json(['message' => 'AI suggestion reviewed and logged successfully.']);
    }

    /**
     * [人機協作] 取得覆核歷史紀錄
     */
    public function getReviewHistory($suggestionId)
    {
        $logs = ReviewLog::where('ai_suggestion_id', $suggestionId)
                         ->orderBy('created_at', 'desc')
                         ->get();

        return response()->json(['suggestion_id' => $suggestionId, 'history' => $logs]);
    }
}
