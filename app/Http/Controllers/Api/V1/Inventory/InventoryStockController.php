<?php

namespace App\Http\Controllers\Api\V1\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\InventoryStock;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class InventoryStockController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = InventoryStock::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = InventoryStock::query()
            ->join('inventories', 'inventories.id', '=', 'inventory_stocks.inventory_id')
            ->join('products', 'products.id', '=', 'inventory_stocks.product_id')
            ->select(
                'inventory_stocks.*',
                'products.name as product_name',
                'products.sku as product_sku',
            )
            ->with('action');

        // Filter by product_id if provided
        if ($request->has('product_id')) {
            $model->where('inventory_stocks.product_id', $request->product_id);
        }

        // Filter by inventory_id if provided
        if ($request->has('inventory_id')) {
            $model->where('inventory_stocks.inventory_id', $request->inventory_id);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'inventories.stock',
                'products.name',
                'products.sku',
                'inventory_stocks.action_type',
                'inventory_stocks.action_id',
                'inventory_stocks.quantity',
                'inventory_stocks.notes',
            ],
            orderBy: $request?->orderBy ?? 'inventory_stocks.notes',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(InventoryStock $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model->load(
            'inventory',
            'product',
            'action',
        ));
    }
}
