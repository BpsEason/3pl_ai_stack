<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Inventory;
use Stancl\Tenancy\Features\TenantConfig;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Stancl\Tenancy\Facades\Tenancy;

class DatabaseSeeder extends Seeder
{
    /**
     * 執行資料庫填充。
     *
     * @return void
     */
    public function run(): void
    {
        // 1. 建立 Tenant（全域資料庫）
        $tenant1 = Tenant::create([
            'id' => 'tenant1',
            'name' => 'Swift 3PL Test Client A',
            'email' => 'client_a@swift3pl.com',
            'data' => [
                'warehouse_location' => 'Taipei Warehouse 1',
                'ai_features_enabled' => true,
                'webhook_url' => 'http://webhook.mock/tenant1'
            ],
            // 這裡應呼叫 Tenancy::createTenant() 來建立獨立資料庫
        ]);

        $tenant2 = Tenant::create([
            'id' => 'tenant2',
            'name' => 'Swift 3PL Test Client B',
            'email' => 'client_b@swift3pl.com',
            'data' => [
                'warehouse_location' => 'Taichung Warehouse 2',
                'ai_features_enabled' => false,
                'webhook_url' => 'http://webhook.mock/tenant2'
            ],
        ]);

        echo "Created Tenants: tenant1, tenant2\n";

        // 2. 針對 Tenant 執行資料庫填充 (租戶資料庫)
        // 實際應用中，應先執行 tenants:migrate
        Tenancy::initialize($tenant1);
        $this->seedTenantData($tenant1->id);
        Tenancy::end();
        
        Tenancy::initialize($tenant2);
        $this->seedTenantData($tenant2->id);
        Tenancy::end();
    }

    /**
     * 填充特定租戶的 WMS 核心資料 (Order, Inventory, etc.)
     * @param string $tenantId
     */
    protected function seedTenantData(string $tenantId): void
    {
        // 建立模擬庫存 (Inventory)
        $inventory = [];
        for ($i = 1; $i <= 5; $i++) {
            $inventory[] = Inventory::create([
                'tenant_id' => $tenantId,
                'sku' => 'SKU-' . Str::upper(Str::random(4)),
                'name' => 'Product ' . $i,
                'location' => 'Aisle-' . rand(1, 5) . '-B' . rand(1, 10),
                'stock' => rand(100, 500),
                'is_hot_item' => ($i <= 2), // 前兩個是熱銷品
            ]);
        }
        echo " - Seeded 5 Inventory items for $tenantId\n";

        // 建立模擬訂單 (Order)
        for ($i = 1; $i <= 10; $i++) {
            $order = Order::create([
                'tenant_id' => $tenantId,
                'order_number' => 'ORD-' . $tenantId . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'status' => $i < 5 ? 'pending' : 'new',
                'shipping_address' => 'Sample Address ' . $i,
                'total_amount' => rand(100, 5000) / 10,
            ]);

            // 建立訂單品項 (OrderItem)
            $itemsCount = rand(1, 3);
            $selectedInventory = collect($inventory)->random($itemsCount);

            foreach ($selectedInventory as $item) {
                OrderItem::create([
                    'tenant_id' => $tenantId,
                    'order_id' => $order->id,
                    'sku' => $item->sku,
                    'quantity' => rand(1, 5),
                    'unit_price' => $order->total_amount / $itemsCount,
                ]);
            }
        }
        echo " - Seeded 10 Orders with items for $tenantId\n";
    }
}
