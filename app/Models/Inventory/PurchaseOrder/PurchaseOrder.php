<?php

namespace App\Models\Inventory\PurchaseOrder;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseOrder extends Model
{
    use LogsActivity;

    protected $fillable = [
        'warehouse_id',
        'reference',
        'ref_number',
        'date',
        'due_date',
        'subtotal',
        'discount',
        'tax',
        'total',
        'supplier',
        'notes',
    ];

    protected $casts = [
        'date' => 'datetime',
        'due_date' => 'datetime',
        'subtotal' => 'float',
        'discount' => 'float',
        'tax' => 'float',
        'total' => 'float',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Master\Warehouse::class);
    }
}
