<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class AISuggestion extends Model
{
    use BelongsToTenant;
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'suggestion_data' => 'array', // 儲存 AI 建議的 JSON 結構
    ];

    public function reviewLogs()
    {
        return $this->hasMany(ReviewLog::class, 'ai_suggestion_id');
    }
}
