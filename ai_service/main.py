import os
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Dict, Any
from starlette.responses import JSONResponse

# 建立 FastAPI 實例
app = FastAPI(
    title="3PL AI Inference Service",
    description="提供揀貨優化、波次分群、ETA 預測等 AI 推論服務。",
    version="1.0.0"
)

# Pydantic Schemas for Request/Response (簡化模型)
class PickingRequest(BaseModel):
    tenant_id: str
    order_items: List[Dict[str, Any]]
    warehouse_map: Dict[str, Any]

class PickingResponse(BaseModel):
    suggestion_id: str = os.urandom(10).hex()
    model_version: str = "v1.2.0"
    optimized_path: List[str]
    estimated_time_seconds: int
    raw_score: float

class WaveRequest(BaseModel):
    tenant_id: str
    orders: List[Dict[str, Any]]
    hot_sku_list: List[str]

class WaveResponse(BaseModel):
    suggestion_id: str = os.urandom(10).hex()
    model_version: str = "v2.0.1"
    wave_groups: Dict[str, List[str]] # Key: Wave ID, Value: List of Order IDs
    total_reduction_percent: float

class ETARequest(BaseModel):
    tenant_id: str
    shipment_id: str
    carrier_info: Dict[str, Any]
    feature_data: Dict[str, Any]

class ETAResponse(BaseModel):
    model_version: str = "v3.1.0"
    predicted_eta: str # ISO 8601 datetime string
    confidence_score: float

# ----------------------------------------------------------------------
# 核心 AI 推論 API
# ----------------------------------------------------------------------

@app.get("/health")
def health_check():
    """健康檢查端點"""
    return {"status": "ok", "service": "3pl_ai_service"}

@app.post("/api/v1/picking_optimization", response_model=PickingResponse)
async def picking_optimization(request: PickingRequest):
    """
    智能揀貨路徑優化
    """
    # 模擬 AI 推論邏輯
    first_item = request.order_items[0]['sku'] if request.order_items else 'Start'
    optimized_path = [first_item, "Aisle 3", "Bay 5", "Packing Station"]
    
    return PickingResponse(
        optimized_path=optimized_path,
        estimated_time_seconds=360,
        raw_score=0.95
    )

@app.post("/api/v1/wave_grouping", response_model=WaveResponse)
async def wave_grouping(request: WaveRequest):
    """
    智能波次分群建議
    """
    # 模擬 AI 推論邏輯
    order_ids = [order['order_id'] for order in request.orders]
    
    # 將訂單分成兩個波次 (Wave-A, Wave-B)
    wave_groups = {
        "W-A": order_ids[:len(order_ids)//2],
        "W-B": order_ids[len(order_ids)//2:]
    }

    return WaveResponse(
        wave_groups=wave_groups,
        total_reduction_percent=12.5
    )

@app.post("/api/v1/eta_prediction", response_model=ETAResponse)
async def eta_prediction(request: ETARequest):
    """
    預計到貨時間 (ETA) 預測
    """
    # 模擬 AI 推論邏輯：預測兩天後到貨
    import datetime
    predicted_date = (datetime.datetime.now() + datetime.timedelta(days=2)).isoformat()

    return ETAResponse(
        predicted_eta=predicted_date,
        confidence_score=0.99
    )

# 錯誤處理範例
@app.exception_handler(Exception)
async def exception_handler(request, exc):
    """全域異常處理"""
    return JSONResponse(
        status_code=500,
        content={"message": f"Internal Server Error: {exc}"}
    )
