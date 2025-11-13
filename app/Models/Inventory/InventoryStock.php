<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryStock extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'inventory_id',
        'product_id',
        'action_type',
        'action_id',
        'quantity',
        'notes',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Master\Product::class);
    }

    public function action()
    {
        return $this->morphTo();
    }
}
