<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Inventory extends Model
{
    use LogsActivity;

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'warehouse_storage_id',
        'stock',
        'min_stock',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'stock' => 'integer',
        'min_stock' => 'integer',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Master\Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Master\Warehouse::class);
    }

    public function warehouseStorage()
    {
        return $this->belongsTo(\App\Models\Master\WarehouseStorage::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(\App\Models\Inventory\PurchaseOrder\PurchaseOrder::class);
    }

    public function salesOrders()
    {
        return $this->hasMany(\App\Models\Inventory\SalesOrder\SalesOrder::class);
    }

    public function stockOpnames()
    {
        return $this->hasMany(\App\Models\Inventory\StockOpname\StockOpname::class);
    }

    public function inventoryStocks()
    {
        return $this->hasMany(InventoryStock::class);
    }

    public function forecastings()
    {
        return $this->hasMany(\App\Models\Forecasting\Forecasting::class);
    }
}
