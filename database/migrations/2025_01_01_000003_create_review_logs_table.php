<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 執行遷移（建立 review_logs 資料表）。
     *
     * 這是 V2 架構的核心，用於實現人機協作 (Human-in-the-Loop) 的審核機制。
     */
    public function up(): void
    {
        // review_logs 應儲存在租戶資料庫中
        Schema::create('review_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id', 36)->index();
            // 關聯到 ai_suggestions (單筆 AI 推論結果)
            $table->uuid('ai_suggestion_id')->nullable(false)->comment('關聯的 AI 建議ID');
            $table->string('feature_type', 50)->comment('特徵類型：PICKING, WAVE, ETA');

            $table->string('model_version', 20)->comment('推論時使用的 AI 模型版本');
            $table->unsignedBigInteger('user_id')->nullable()->comment('執行覆核的用戶 ID');

            // 覆核動作：ACCEPT (接受), REJECT (拒絕), MODIFY (修改並接受)
            $table->enum('action', ['ACCEPT', 'REJECT', 'MODIFY'])->nullable(false)->comment('人機協作覆核動作');
            $table->text('reason')->nullable()->comment('覆核或拒絕的原因說明');

            // 記錄原始 AI 建議資料和人工修改後的資料，用於模型再訓練與版本追蹤
            $table->json('original_data')->comment('原始 AI 建議 JSON');
            $table->json('reviewed_data')->nullable()->comment('人工修改後的 JSON');

            $table->timestamps();

            // 外部鍵約束：假設 ai_suggestions 表已在同一個租戶 DB 中建立
            $table->foreign('ai_suggestion_id')
                  ->references('id')->on('ai_suggestions')
                  ->onDelete('cascade');

            $table->index(['ai_suggestion_id', 'action']);
        });
    }

    /**
     * 回滾遷移。
     */
    public function down(): void
    {
        Schema::dropIfExists('review_logs');
    }
};
