<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class WarehouseStorage extends Model
{
    use LogsActivity;

    protected $fillable = [
        'warehouse_id',
        'type',
        'code',
        'name',
        'description',
        'capacity',
        'capacity_used',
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

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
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
}
