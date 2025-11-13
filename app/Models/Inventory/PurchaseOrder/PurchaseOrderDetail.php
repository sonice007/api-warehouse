<?php

namespace App\Models\Inventory\PurchaseOrder;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseOrderDetail extends Model
{
    use LogsActivity;

    protected $fillable = [
        'purchase_order_id',
        'inventory_id',
        'warehouse_storage_id',
        'product_id',
        'description',
        'quantity',
        'price',
        'subtotal',
        'discount_type',
        'discount_rate',
        'discount_value',
        'tax_rate',
        'tax_value',
        'total',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'float',
        'subtotal' => 'float',
        'discount_rate' => 'float',
        'discount_value' => 'float',
        'tax_rate' => 'float',
        'tax_value' => 'float',
        'total' => 'float',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function inventory()
    {
        return $this->belongsTo(\App\Models\Inventory\Inventory::class);
    }

    public function warehouseStorage()
    {
        return $this->belongsTo(WarehouseStorage::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function action()
    {
        return $this->morphOne(\App\Models\Inventory\InventoryStock::class, 'action');
    }
}
