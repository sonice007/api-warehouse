<?php

namespace App\Models\Inventory\StockOpname;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StockOpname extends Model
{
    use LogsActivity;

    protected $fillable = [
        'inventory_id',
        'date',
        'initial_stock',
        'counted_stock',
        'difference',
        'cogs',
        'total',
        'notes',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function inventory()
    {
        return $this->belongsTo(\App\Models\Inventory\Inventory::class);
    }

    public function action()
    {
        return $this->morphOne(\App\Models\Inventory\InventoryStock::class, 'action');
    }
}
