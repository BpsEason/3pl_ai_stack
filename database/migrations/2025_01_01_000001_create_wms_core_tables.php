<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 執行遷移（建立 WMS 核心資料表）。
     */
    public function up(): void
    {
        // WMS 核心：庫存 Inventory
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id', 36)->index();
            $table->string('sku', 50)->unique();
            $table->string('name');
            $table->string('location', 50)->comment('倉儲儲位');
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_hot_item')->default(false)->comment('熱銷品標記，供 AI 模型使用');
            $table->timestamps();
        });

        // WMS 核心：訂單 Order
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id', 36)->index();
            $table->string('order_number')->unique();
            $table->enum('status', ['new', 'pending', 'picking', 'shipped', 'cancelled']);
            $table->string('shipping_address');
            $table->decimal('total_amount', 10, 2);
            $table->timestamps();
        });
        
        // WMS 核心：訂單品項 OrderItem
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id', 36)->index();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('sku', 50); // 這裡不設外部鍵，假設 SKU 可能不存在於 Inventory
            $table->unsignedSmallInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->timestamps();
            
            $table->index(['order_id', 'sku']);
        });
    }

    /**
     * 回滾遷移。
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('inventories');
    }
};
