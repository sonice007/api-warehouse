<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Product extends Model
{
    use LogsActivity;

    protected $fillable = [
        'product_category_id',
        'sku',
        'name',
        'description',
        'price',
        'stock',
        'min_stock',
        'unit',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'stock' => 'integer',
        'min_stock' => 'integer',
        'price' => 'float',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function inventories()
    {
        return $this->hasMany(\App\Models\Inventory\Inventory::class);
    }

    public function purchaseOrderDetails()
    {
        return $this->hasMany(\App\Models\Inventory\PurchaseOrder\PurchaseOrderDetail::class);
    }

    public function salesOrderDetails()
    {
        return $this->hasMany(\App\Models\Inventory\SalesOrder\SalesOrderDetail::class);
    }

    public function inventoryStocks()
    {
        return $this->hasMany(\App\Models\Inventory\InventoryStock::class);
    }

    public function forecastings()
    {
        return $this->hasMany(\App\Models\Forecasting\Forecasting::class);
    }
}
