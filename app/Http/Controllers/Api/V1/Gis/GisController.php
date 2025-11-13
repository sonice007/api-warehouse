<?php

namespace App\Http\Controllers\Api\V1\Gis;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Inventory;
use App\Models\Master\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class GisController extends Controller
{
    protected string $prefix = 'gis:';

    public function warehouses(Request $request)
    {
        $this->authorize('view'.Warehouse::class);

        // forceRefresh to bypass cache
        if ($request->has('forceRefresh') && $request?->forceRefresh) {
            Cache::forget($this->prefix.'warehouses');
        }

        // Set cache ttl to 1 hour
        $ttl = now()->addHours(1);
        $warehouses = Cache::remember($this->prefix.'warehouses', $ttl, function () {
            return Warehouse::query()
                ->where('status', true)
                ->get();
        });

        return $this->responseWithSuccess($warehouses);
    }

    public function show(Request $request, Warehouse $warehouse)
    {
        $this->authorize('show'.Warehouse::class);

        // forceRefresh to bypass cache
        if ($request->has('forceRefresh') && $request?->forceRefresh) {
            Cache::forget($this->prefix.'warehouses:'.$warehouse->id);
            Cache::forget($this->prefix.'warehouses:'.$warehouse->id.':categories');
        }

        // Set cache ttl to 1 hour
        $ttl = now()->addHours(1);

        // Total products in the warehouse
        $totalProduct = Cache::remember($this->prefix.'warehouses:'.$warehouse->id, $ttl, function () use ($warehouse) {
            return Inventory::query()
                ->join('products', 'inventories.product_id', '=', 'products.id')
                ->where('inventories.warehouse_id', $warehouse->id)
                ->distinct('products.id')
                ->select(
                    DB::raw('count(products.id) as total_product'),
                    DB::raw('sum(products.price * inventories.stock) as total_value'),
                )
                ->first();
        });
        // Total product categories in the warehouse
        $totalProductCategory = Cache::remember($this->prefix.'warehouses:'.$warehouse->id.':categories', $ttl, function () use ($warehouse) {
            return Inventory::query()
                ->join('products', 'inventories.product_id', '=', 'products.id')
                ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
                ->distinct('product_categories.id')
                ->where('inventories.warehouse_id', $warehouse->id)
                ->count('product_categories.id');
        });

        return $this->responseWithSuccess([
            'product' => $totalProduct,
            'total_product_category' => $totalProductCategory,
        ]);
    }
}
