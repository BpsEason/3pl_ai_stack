<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class ReviewLog extends Model
{
    use BelongsToTenant;
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'original_data' => 'array',
        'reviewed_data' => 'array',
    ];

    public function aiSuggestion()
    {
        return $this->belongsTo(AISuggestion::class, 'ai_suggestion_id');
    }
}
