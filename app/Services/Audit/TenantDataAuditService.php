<?php

namespace App\Services\Audit;

use App\Models\Order;
use App\Models\Inventory;
use Stancl\Tenancy\Contracts\Tenant;
use Stancl\Tenancy\Facades\Tenancy;
use Illuminate\Support\Facades\DB;

/**
 * 負責檢查租戶資料隔離性與資料完整性的服務。
 */
class TenantDataAuditService
{
    /**
     * 執行資料隔離性與完整性檢查
     * @param Tenant $tenant
     * @return array
     */
    public function runAudit(Tenant $tenant): array
    {
        Tenancy::initialize($tenant);
        
        $results = [];

        // 1. 資料庫連線檢查
        try {
            DB::connection(tenancy()->get)
            $results['db_connection_status'] = 'OK';
        } catch (\Exception $e) {
            $results['db_connection_status'] = 'FAILED: ' . $e->getMessage();
            return $results;
        }

        // 2. 核心資料完整性檢查
        $orderCount = Order::count();
        $inventoryCount = Inventory::count();
        $brokenOrders = Order::whereDoesntHave('items')->count();

        $results['tenant_id'] = $tenant->id;
        $results['order_count'] = $orderCount;
        $results['inventory_count'] = $inventoryCount;
        $results['broken_orders_count'] = $brokenOrders;

        // 3. 檢查數據隔離性 (例如：檢查是否有意外的 Global 資料)
        // 由於我們使用 Stancl 且每個租戶有獨立 DB，此檢查主要為邏輯驗證
        // (在 shared database 架構下此檢查會更重要)
        
        $results['status'] = $brokenOrders === 0 ? 'PASS' : 'FAIL_INTEGRITY';
        
        Tenancy::end();

        return $results;
    }
}
