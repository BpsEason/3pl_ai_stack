<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PickingController;

// 此路由檔案將在 Stancl Tenancy 初始化租戶後載入
Route::middleware(['api', 'auth:sanctum'])->prefix('wms/v2')->group(function () {
    // 揀貨/波次模組 (AI 強化)
    Route::controller(PickingController::class)->group(function () {
        Route::post('picking/optimize', 'optimizePickingPath');
        Route::post('wave/suggest', 'suggestWaveGrouping');
        
        // 人機協作覆核端點
        Route::post('review/{suggestionId}', 'reviewAISuggestion');
        Route::get('review/{suggestionId}/history', 'getReviewHistory');
    });

    // ETA 預測與承運商推薦 (Shipping/ETA)
    Route::post('shipment/{id}/eta', [App\Http\Controllers\ShippingController::class, 'predictETA']);
    Route::get('inventory/features', [App\Http\Controllers\InventoryController::class, 'getFeatures']);
    
    // 資料治理/審計 - 僅限超級管理員使用
    // Route::get('audit/data-integrity', [App\Http\Controllers\AuditController::class, 'runDataAudit']);
});
