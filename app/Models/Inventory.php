<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Inventory extends Model
{
    use BelongsToTenant;
    protected $guarded = [];

    protected $casts = [
        'is_hot_item' => 'boolean',
    ];
}
