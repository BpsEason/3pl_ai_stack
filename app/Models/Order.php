<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Order extends Model
{
    use BelongsToTenant; // 確保 Order 屬於特定租戶
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
