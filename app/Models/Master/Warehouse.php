<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Warehouse extends Model
{
    use LogsActivity;

    protected $fillable = [
        'code',
        'name',
        'address',
        'description',
        'latitude',
        'longitude',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function storages()
    {
        return $this->hasMany(WarehouseStorage::class, 'warehouse_id');
    }

    public function inventories()
    {
        return $this->hasMany(\App\Models\Inventory\Inventory::class, 'warehouse_id');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(\App\Models\Inventory\PurchaseOrder\PurchaseOrder::class, 'warehouse_id');
    }

    public function salesOrders()
    {
        return $this->hasMany(\App\Models\Inventory\SalesOrder\SalesOrder::class, 'warehouse_id');
    }
}
