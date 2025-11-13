<?php

namespace App\Http\Controllers\Api\V1\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\InventoryStock;
use App\Models\Inventory\StockOpname\StockOpname;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = StockOpname::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = StockOpname::query()
            ->join('inventories', 'stock_opnames.inventory_id', '=', 'inventories.id')
            ->join('warehouses', 'inventories.warehouse_id', '=', 'warehouses.id')
            ->leftJoin('warehouse_storages', 'inventories.warehouse_storage_id', '=', 'warehouse_storages.id')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->select(
                'stock_opnames.*',
                'inventories.stock as inventory_stock',
                'warehouses.name as warehouse_name',
                'warehouses.code as warehouse_code',
                'warehouse_storages.name as warehouse_storage_name',
                'warehouse_storages.code as warehouse_storage_code',
                'products.name as product_name',
                'products.sku as product_sku',
            );

        // Filter by warehouse_id if provided
        if ($request->has('warehouse_id')) {
            $model->where('inventories.warehouse_id', $request->warehouse_id);
        }

        // Filter by product_id if provided
        if ($request->has('product_id')) {
            $model->where('inventories.product_id', $request->product_id);
        }

        // Filter by warehouse_storage_id if provided
        if ($request->has('warehouse_storage_id')) {
            $model->where('inventories.warehouse_storage_id', $request->warehouse_storage_id);
        }

        // Filter by date range if provided
        if ($request->has('date_from')) {
            $model->whereDate('stock_opnames.date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $model->whereDate('stock_opnames.date', '<=', $request->date_to);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'inventories.stock',
                'warehouses.name',
                'warehouses.code',
                'warehouse_storages.name',
                'warehouse_storages.code',
                'products.name',
                'products.sku',
                'stock_opnames.date',
                'stock_opnames.initial_stock',
                'stock_opnames.counted_stock',
                'stock_opnames.difference',
                'stock_opnames.cogs',
                'stock_opnames.total',
                'stock_opnames.notes',
            ],
            orderBy: $request?->orderBy ?? 'stock_opnames.date',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(StockOpname $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model->load(
            'inventory.warehouse',
            'inventory.warehouseStorage',
            'inventory.product',
        ));
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'date' => 'required|date',
            'initial_stock' => 'required|integer|min:0',
            'counted_stock' => 'required|integer|min:0',
            'difference' => 'required|integer',
            'cogs' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $model = StockOpname::create($data);

        // Adjust the general stock based on the difference
        $model->inventory()->increment('stock', $data['difference']);
        $model->inventory->product()->increment('stock', $data['difference']);

        // History Log
        InventoryStock::create([
            'inventory_id' => $model->inventory->id,
            'product_id' => $model->inventory->product_id,
            'action_type' => StockOpname::class,
            'action_id' => $model->id,
            'quantity' => $model->difference,
            'notes' => 'Stock opname adjustment',
        ]);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, StockOpname $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'date' => 'required|date',
            'initial_stock' => 'required|integer|min:0',
            'counted_stock' => 'required|integer|min:0',
            'difference' => 'required|integer',
            'cogs' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Revert the previous stock adjustment
        $model->inventory()->decrement('stock', $model->difference);
        $model->inventory->product()->decrement('stock', $model->difference);

        // Delete previous history log
        InventoryStock::query()
            ->where('action_type', StockOpname::class)
            ->where('action_id', $model->id)
            ->delete();

        $model->update($data);

        // Apply the new stock adjustment
        $model->inventory()->increment('stock', $data['difference']);
        $model->inventory->product()->increment('stock', $data['difference']);

        // New History Log
        InventoryStock::create([
            'inventory_id' => $model->inventory->id,
            'product_id' => $model->inventory->product_id,
            'action_type' => StockOpname::class,
            'action_id' => $model->id,
            'quantity' => $model->difference,
            'notes' => 'Stock opname adjustment (updated)',
        ]);

        return $this->responseWithSuccess($model);
    }

    public function destroy(StockOpname $model)
    {
        $this->authorize('delete'.$this->model);

        // Revert the stock adjustment before deleting
        $model->inventory()->decrement('stock', $model->difference);
        $model->inventory->product()->decrement('stock', $model->difference);

        // Delete history log
        InventoryStock::query()
            ->where('action_type', StockOpname::class)
            ->where('action_id', $model->id)
            ->delete();

        return $this->responseWithSuccess($model->delete());
    }
}
