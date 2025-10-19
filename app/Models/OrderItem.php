<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class OrderItem extends Model
{
    use BelongsToTenant;
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
