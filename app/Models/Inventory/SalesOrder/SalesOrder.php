<?php

namespace App\Models\Inventory\SalesOrder;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SalesOrder extends Model
{
    use LogsActivity;

    protected $fillable = [
        'warehouse_id',
        'reference',
        'ref_number',
        'date',
        'subtotal',
        'discount',
        'tax',
        'total',
        'partner',
        'notes',
        'status',
    ];

    protected $casts = [
        'date' => 'datetime',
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
        return $this->hasMany(SalesOrderDetail::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Master\Warehouse::class);
    }
}
