# 3pl_ai_stack: AI-Enhanced Multi-Tenant WMS/OMS System

[![Docker](https://img.shields.io/badge/Docker-Supported-blue?logo=docker)](https://docker.com)
[![Laravel](https://img.shields.io/badge/Laravel-v10-red?logo=laravel)](https://laravel.com)
[![FastAPI](https://img.shields.io/badge/FastAPI-v0.100-green?logo=fastapi)](https://fastapi.tiangolo.com)

3pl_ai_stack is a robust, multi-tenant Warehouse Management System (WMS) and Order Management System (OMS) platform designed for third-party logistics (3PL) providers. It integrates advanced AI capabilities for picking optimization, wave grouping, ETA prediction, and carrier recommendations, while incorporating human-in-the-loop review mechanisms for data governance and reliability. The system is built to scale for multiple brands/tenants with strict data isolation.

This repository provides a complete backend skeleton generated via a Bash script, ready for development and deployment.

## 專案簡介

3pl_ai_stack 是一個基於 Laravel 和 FastAPI 構建的多租戶倉儲物流平台，專注於 AI 強化功能。系統支援訂單管理、庫存追蹤、揀貨優化、出貨推薦等核心 WMS/OMS 流程，並整合 AI 模型來提升效率與決策品質。透過人機協作機制，操作員可審核 AI 建議，確保系統的可靠性和資料治理。專案適用於 3PL 供應商，支援多品牌獨立運作，並強調資料隔離與監控。

專案使用 Docker 容器化，易於部署至雲端或本地環境。目前版本為 V2，聚焦 AI 整合與治理強化。

## 核心亮點

- **使用 Stancl Tenancy 建立多租戶架構**：實現 Landlord/Tenant 資料隔離，支援多品牌獨立資料庫與 Redis 快取。
- **揀貨路徑優化支援降級策略**：AI 推論失敗時自動回退至預設路徑，確保業務連續性。
- **波次分群支援 SKU 熱度與危險品特徵**：基於 SKU 熱度、目的地相似度等特徵進行智能分群，優化倉庫作業效率。
- **ETA 預測整合承運商推薦**：結合重量、天氣等特徵預測到貨時間，並推薦最佳承運商（如 BlackCat 或 SFExpress）。
- **ReviewLog 支援版本控管與審核理由**：記錄每筆 AI 建議的原始/審核資料、版本號與變更理由，強化資料追蹤與合規。
- **所有 AI 推論皆有事件記錄與治理機制**：透過 `AIInferenceFailed` 事件自動記錄失敗，並整合至日誌系統，支援監控與審計。

## 系統架構圖

以下是系統的高層架構圖，使用文字 ASCII 藝術表示：

```
+--------------------+     +--------------------+
|   Landlord DB      |     |   Tenant DB(s)     |
| (Global Config)    |     | (Per-Brand Data)   |
| - Tenants Table    |     | - Orders           |
|                    |     | - Inventory        |
|                    |     | - AISuggestions    |
|                    |     | - ReviewLogs       |
+--------------------+     +--------------------+
           |                          |
           |                          |
+--------------------+     +--------------------+
|   Laravel Backend  |<--->|   FastAPI AI Service |
| - Multi-Tenant     |     | - Picking Opt. API  |
| - WMS/OMS Logic    |     | - Wave Grouping API |
| - Services/Events  |     | - ETA Prediction API|
| - Horizon Queue    |     | - Carrier Rec. API  |
+--------------------+     +--------------------+
           |                          |
           +--------------------------+
                      |
                +------------+
                |  Redis     |
                | (Cache/Queue)|
                +------------+
                      |
                +------------+
                |  Docker    |
                |  Compose   |
                +------------+
```

- **Landlord Layer**：全局租戶管理。
- **Tenant Layer**：每個租戶獨立資料與邏輯。
- **AI Microservice**：獨立 FastAPI 服務處理推論，透過 HTTP 呼叫整合。
- **Storage**：MySQL (DB) + Redis (Cache/Queue)。
- **Deployment**：全容器化，支援水平擴展。

## 技術棧

- **後端框架**：Laravel 10+ (PHP 8.3)，處理 WMS/OMS 核心邏輯、多租戶與事件系統。
- **AI 微服務**：FastAPI (Python 3.11)，模擬 AI 推論（可擴展至真實模型如 TensorFlow/PyTorch）。
- **多租戶**：Stancl/Tenancy，提供資料庫/Redis 隔離。
- **佇列與監控**：Laravel Horizon + Redis，支援 AI 專用隊列（如 `picking_speed`）。
- **資料庫**：MySQL 8.0，支援遷移與種子資料。
- **容器化**：Docker Compose，整合 Laravel、FastAPI、MySQL、Redis。
- **CI/CD**：GitHub Actions，包含測試與租戶審計。
- **其他**：Illuminate/Http (API 呼叫)、Log (監控)。

## 啟動方式（Docker）

### 先決條件
- 安裝 Docker 和 Docker Compose（本地或雲端環境，如 GitHub Codespaces）。

### 步驟
1. **複製環境檔案**：
   ```bash
   cp .env.example .env
   ```
   編輯 `.env` 以調整資料庫、AI 服務 URL 等設定。

2. **建置與啟動容器**：
   ```bash
   docker compose up -d --build
   ```
   - 這會啟動 Laravel、FastAPI、MySQL、Redis 等服務。
   - Laravel API 可用於 `http://localhost:80`。
   - AI 服務健康檢查：`curl http://localhost:8000/health`。

3. **安裝依賴與初始化**：
   ```bash
   docker exec -it swift_3pl_app composer install
   docker exec -it swift_3pl_app php artisan key:generate
   docker exec -it swift_3pl_app php artisan migrate:fresh --seed
   docker exec -it swift_3pl_app php artisan tenants:migrate --refresh --seed
   ```

4. **測試 AI 整合**：
   - 使用 Postman 呼叫 `POST http://localhost:80/wms/v2/wave/suggest` 以測試波次建議。

5. **停止服務**：
   ```bash
   docker compose down
   ```

## API 路由總覽

所有租戶路由位於 `routes/tenant.php`，使用 `/wms/v2` 前綴，並受租戶中介層保護。

| 方法 | 路由 | 描述 | 參數範例 |
|------|------|------|----------|
| POST | `/wms/v2/picking/optimize` | 智能揀貨路徑優化 | `{"order_ids": [1, 2]}` |
| POST | `/wms/v2/wave/suggest` | 智能波次分群建議 | `{"order_ids": [1, 2, 3]}` |
| POST | `/wms/v2/shipment/{id}/eta` | ETA 預測與承運商推薦 | `{"id": 1}` |
| POST | `/wms/v2/review/{suggestionId}` | 覆核 AI 建議 | `{"action": "MODIFY", "reason": "調整路徑", "reviewed_data": {...}}` |
| GET | `/wms/v2/review/{suggestionId}/history` | 獲取覆核歷史 | `{suggestionId: "uuid"}` |
| GET | `/wms/v2/inventory/features` | 獲取庫存特徵 | - |
| GET | `/wms/v2/audit/data-integrity` | 資料完整性審計（管理員專用） | - |

## 資料庫模型簡介

- **Tenant**：全局模型，管理多租戶（如 ID、名稱）。
- **Order**：租戶模型，儲存訂單資訊（狀態、總額、預測 ETA、目的地郵遞區號、追蹤號、推薦承運商）。
- **OrderItem**：訂單項目（SKU、數量、已揀數量）。
- **Inventory**：庫存管理（SKU、數量、位置、區域、熱度指數）。
- **AISuggestion**：AI 建議儲存（類型、結果、決策、是否覆核、審核者、模型版本）。
- **ReviewLog**：覆核紀錄（原始資料、最終資料、變更理由、版本）。

所有租戶模型使用 `BelongsToTenant` trait 確保隔離。

## AI 模型整合說明

AI 功能透過獨立 FastAPI 微服務 (`ai_service/main.py`) 實現，Laravel 服務使用 HTTP 呼叫整合。

- **揀貨路徑優化**：`/api/v1/picking_optimization`，基於位置、SKU 熱度計算最佳路徑，支持降級策略（模擬結果為排序位置）。
- **波次分群**：`/api/v1/wave_grouping`，支援 SKU 熱度與危險品特徵，輸出波次群組與效能指標。
- **ETA 預測**：`/api/v1/eta_prediction`，整合重量、SLA 率、天氣等特徵，輸出預測天數。
- **承運商推薦**：`/api/v1/recommend_carrier`，基於 ETA 與成本推薦（如 BlackCat 適合輕量本地）。
- **版本查詢**：`/version`，回傳模型版本與狀態。

所有推論皆記錄事件，失敗時觸發 `AIInferenceFailed`。

## 人機協作流程

1. **AI 生成建議**：系統呼叫 AI API 產生建議，儲存至 `AISuggestion`。
2. **操作員覆核**：透過 `/wms/v2/review/{suggestionId}` API，選擇 ACCEPT/REJECT/MODIFY。
3. **記錄歷史**：每筆覆核儲存至 `ReviewLog`，包含原始/最終資料、理由與版本號。
4. **更新決策**：覆核後更新 `AISuggestion.reviewed_data` 與狀態。
5. **治理**：支援版本控管，確保可追蹤與審計。

此機制強化 AI 可靠性，操作員可調整基於業務知識。

## 事件與監控機制

- **AIInferenceFailed**：AI 推論失敗時觸發，記錄類型、訊息與訂單 ID，透過監聽器寫入日誌。
- **OrderPickingOptimized**：優化完成時觸發，可擴展通知或審核。
- **ShipmentCreated**：出貨建立時觸發，派發高優先級 Webhook 通知。
- **Horizon 監控**：獨立隊列處理 AI 任務，支援自動平衡與重試。
- **治理機制**：所有 AI 呼叫記錄模型版本；`TenantDataAuditService` 在 CI/CD 中檢查租戶隔離。

日誌整合 Laravel Log，支援 Sentry 或 ELK 擴展。