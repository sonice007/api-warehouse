<?php

namespace App\Http\Controllers\Api\V1\Forecasting;

use App\Http\Controllers\Controller;
use App\Models\Forecasting\Forecasting;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ForecastingController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Forecasting::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = Forecasting::query()
            ->join('inventories', 'forecastings.inventory_id', '=', 'inventories.id')
            ->join('warehouses', 'inventories.warehouse_id', '=', 'warehouses.id')
            ->leftJoin('warehouse_storages', 'inventories.warehouse_storage_id', '=', 'warehouse_storages.id')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->select(
                'forecastings.*',
                'inventories.stock as inventory_stock',
                'warehouses.name as warehouse_name',
                'warehouses.code as warehouse_code',
                'warehouse_storages.name as warehouse_storage_name',
                'warehouse_storages.code as warehouse_storage_code',
                'products.name as product_name',
                'products.sku as product_sku',
            );

        // Filter by month if provided
        if ($request->has('month')) {
            $model->whereMonth('forecastings.forecasted_at', $request->month);
        }

        // Filter by year if provided
        if ($request->has('year')) {
            $model->whereYear('forecastings.forecasted_at', $request->year);
        }

        // Filter by date range if provided
        if ($request->has('date_from')) {
            $model->whereDate('forecastings.forecasted_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $model->whereDate('forecastings.forecasted_at', '<=', $request->date_to);
        }

        // Filter product_id if provided
        if ($request->has('product_id')) {
            $model->where('forecastings.product_id', $request->product_id);
        }

        // Filter inventory_id if provided
        if ($request->has('inventory_id')) {
            $model->where('forecastings.inventory_id', $request->inventory_id);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'forecastings.alpha',
                'forecastings.forecast_next_month',
                'forecastings.forecasted_at',
                'inventories.stock',
                'warehouses.name',
                'warehouses.code',
                'warehouse_storages.name',
                'warehouse_storages.code',
                'products.name',
                'products.sku',
            ],
            orderBy: $request?->orderBy ?? 'forecastings.forecasted_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }
}
