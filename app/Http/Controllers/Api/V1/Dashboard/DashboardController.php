<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Inventory\PurchaseOrder\PurchaseOrderDetail;
use App\Models\Inventory\SalesOrder\SalesOrderDetail;
use App\Models\Master\Product;
use App\Models\Master\ProductCategory;
use App\Models\Master\Warehouse;
use App\Models\Master\WarehouseStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected string $prefix = 'dashboard:';

    public function header(Request $request)
    {
        // forceRefresh to bypass cache
        if ($request->has('forceRefresh') && $request?->forceRefresh) {
            Cache::forget($this->prefix.'total:category');
            Cache::forget($this->prefix.'total:product');
            Cache::forget($this->prefix.'total:warehouse');
            Cache::forget($this->prefix.'total:warehouse_storage');
        }

        // Cache data for 10 minutes
        $ttl = now()->addMinutes(10);
        $totalCategory = Cache::remember($this->prefix.'total:category', $ttl, function () {
            return ProductCategory::count();
        });
        $totalProduct = Cache::remember($this->prefix.'total:product', $ttl, function () {
            return Product::count();
        });
        $totalWarehouse = Cache::remember($this->prefix.'total:warehouse', $ttl, function () {
            return Warehouse::count();
        });
        $totalWarehouseStorage = Cache::remember($this->prefix.'total:warehouse_storage', $ttl, function () {
            return WarehouseStorage::count();
        });

        return $this->responseWithSuccess([
            'total_category' => $totalCategory,
            'total_product' => $totalProduct,
            'total_warehouse' => $totalWarehouse,
            'total_warehouse_storage' => $totalWarehouseStorage,
        ]);
    }

    public function monthlyPurchaseOrder(Request $request)
    {
        // Cache data for 10 minutes
        $ttl = now()->addMinutes(10);
        $year = $request->input('year', date('Y'));

        // forceRefresh to bypass cache
        if ($request->has('forceRefresh') && $request?->forceRefresh) {
            Cache::forget($this->prefix.'monthly:purchase_order:'.$year);
        }

        $data = Cache::remember($this->prefix.'monthly:purchase_order:'.$year, $ttl, function () use ($year) {
            $monthlyData = [];

            for ($month = 1; $month <= 12; $month++) {
                $order = PurchaseOrderDetail::query()
                    ->whereHas('purchaseOrder', function ($query) use ($year, $month) {
                        $query->whereYear('date', $year)
                            ->whereMonth('date', $month);
                    })
                    ->select(
                        DB::raw('SUM(quantity) as total_quantity'),
                        DB::raw('SUM(total) as total_amount')
                    )
                    ->first();

                $monthlyData[] = [
                    'month' => $month,
                    'total_product' => $order->total_quantity ?? 0,
                    'total' => $order->total_amount ?? 0,
                ];
            }

            return $monthlyData;
        });

        return $this->responseWithSuccess($data);
    }

    public function monthlySalesOrder(Request $request)
    {
        // Cache data for 10 minutes
        $ttl = now()->addMinutes(10);
        $year = $request->input('year', date('Y'));

        // forceRefresh to bypass cache
        if ($request->has('forceRefresh') && $request?->forceRefresh) {
            Cache::forget($this->prefix.'monthly:sales_order:'.$year);
        }

        $data = Cache::remember($this->prefix.'monthly:sales_order:'.$year, $ttl, function () use ($year) {
            $monthlyData = [];

            for ($month = 1; $month <= 12; $month++) {
                $order = SalesOrderDetail::query()
                    ->whereHas('salesOrder', function ($query) use ($year, $month) {
                        $query->whereYear('date', $year)
                            ->whereMonth('date', $month);
                    })
                    ->select(
                        DB::raw('SUM(quantity) as total_quantity'),
                        DB::raw('SUM(total) as total_amount')
                    )
                    ->first();

                $monthlyData[] = [
                    'month' => $month,
                    'total_product' => $order->total_quantity ?? 0,
                    'total' => $order->total_amount ?? 0,
                ];
            }

            return $monthlyData;
        });

        return $this->responseWithSuccess($data);
    }
}
