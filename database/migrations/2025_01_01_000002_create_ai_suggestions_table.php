<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 執行遷移（建立 ai_suggestions 資料表）。
     */
    public function up(): void
    {
        // 儲存 AI 模型推論結果
        Schema::create('ai_suggestions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id', 36)->index();
            $table->enum('feature_type', ['PICKING', 'WAVE', 'ETA', 'CARRIER'])->comment('AI 功能類型');
            $table->string('model_version', 20)->comment('使用的 AI 模型版本');
            
            $table->json('target_ids')->comment('這次建議影響的訂單ID、波次ID等目標ID清單');
            $table->json('suggestion_data')->comment('AI 推論出來的完整建議 JSON');
            
            // 狀態：pending_review, reviewed, applied, rejected
            $table->enum('status', ['pending_review', 'reviewed', 'applied', 'rejected'])->default('pending_review');
            $table->boolean('is_accepted')->default(false)->comment('是否已被最終接受/應用');
            
            $table->timestamps();
        });
    }

    /**
     * 回滾遷移。
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_suggestions');
    }
};
