<?php

namespace App\Services\Features;

use App\Models\Order;
use App\Models\Inventory;

/**
 * 負責從 WMS 核心資料庫中萃取 AI 模型所需的特徵數據。
 */
class FeatureExtractor
{
    /**
     * 萃取揀貨優化所需的特徵
     * @param array $orderIds
     * @return array
     */
    public function extractPickingFeatures(array $orderIds): array
    {
        $orders = Order::with('items.inventory')->whereIn('id', $orderIds)->get();
        
        $orderItems = [];
        $warehouseMap = [
            'layout' => 'snake',
            'locations' => Inventory::pluck('location', 'sku')->toArray()
        ];
        
        // 模擬從訂單中整理出揀貨品項清單
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $orderItems[] = [
                    'sku' => $item->sku,
                    'quantity' => $item->quantity,
                    'location' => $item->inventory->location ?? 'Unknown'
                ];
            }
        }

        return [
            'order_items' => $orderItems,
            'warehouse_map' => $warehouseMap,
            'tenant_id' => tenant('id')
        ];
    }

    /**
     * 萃取波次分群所需的特徵
     * @param array $orderIds
     * @return array
     */
    public function extractWaveFeatures(array $orderIds): array
    {
        $orders = Order::with('items')->whereIn('id', $orderIds)->get();
        $hotSkus = Inventory::where('is_hot_item', true)->pluck('sku')->toArray();
        
        $orderData = $orders->map(function($order) {
            return [
                'order_id' => $order->id,
                'shipping_method' => 'Standard', // 模擬特徵
                'item_count' => $order->items->count(),
                'total_weight' => rand(1, 100), // 模擬特徵
                'has_hazardous_goods' => (bool)rand(0, 1)
            ];
        })->toArray();

        return [
            'orders' => $orderData,
            'hot_sku_list' => $hotSkus,
            'tenant_id' => tenant('id')
        ];
    }
    
    // ... 其他特徵萃取方法 (如 ETA 預測)
}
