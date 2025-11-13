<?php

namespace App\Models\Forecasting;

use Illuminate\Database\Eloquent\Model;

class Forecasting extends Model
{
    protected $fillable = [
        'product_id',
        'inventory_id',
        'latest_3_months',
        'alpha',
        'forecast_next_month',
        'forecasted_at',
    ];

    protected $casts = [
        'latest_3_months' => 'array',
        'forecasted_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(\App\Models\Master\Product::class);
    }

    public function inventory()
    {
        return $this->belongsTo(\App\Models\Inventory\Inventory::class);
    }
}
