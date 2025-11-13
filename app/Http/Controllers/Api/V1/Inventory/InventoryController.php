<?php

namespace App\Http\Controllers\Api\V1\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Inventory;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Inventory::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = Inventory::query()
            ->join('warehouses', 'inventories.warehouse_id', '=', 'warehouses.id')
            ->leftJoin('warehouse_storages', 'inventories.warehouse_storage_id', '=', 'warehouse_storages.id')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->select(
                'inventories.*',
                'warehouses.name as warehouse_name',
                'warehouses.code as warehouse_code',
                'warehouse_storages.name as warehouse_storage_name',
                'warehouse_storages.code as warehouse_storage_code',
                'products.name as product_name',
                'products.sku as product_sku',
            );

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('inventories.status', $request->status);
        }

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

        // Filter low stock inventories if requested
        if ($request->has('low_stock') && $request->low_stock) {
            $model->whereColumn('inventories.stock', '<=', 'inventories.min_stock');
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'inventories.stock',
                'inventories.min_stock',
                'warehouses.name',
                'warehouses.code',
                'warehouse_storages.name',
                'warehouse_storages.code',
                'products.name',
                'products.sku',
            ],
            orderBy: $request?->orderBy ?? 'inventories.stock',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(Inventory $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'warehouse_storage_id' => 'nullable|exists:warehouse_storages,id',
            'min_stock' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        // Check if product already exists in the specified warehouse and storage
        $existingInventory = Inventory::where('product_id', $data['product_id'])
            ->where('warehouse_id', $data['warehouse_id'])
            ->where('warehouse_storage_id', $data['warehouse_storage_id'] ?? null)
            ->first();

        if ($existingInventory) {
            return $this->responseWithError('Inventory for this product in the specified warehouse and storage already exists.', 422);
        }

        $model = Inventory::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, Inventory $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'warehouse_storage_id' => 'nullable|exists:warehouse_storages,id',
            'min_stock' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        // Check if updating to a combination that already exists
        $existingInventory = Inventory::where('product_id', $data['product_id'])
            ->where('warehouse_id', $data['warehouse_id'])
            ->where('warehouse_storage_id', $data['warehouse_storage_id'] ?? null)
            ->where('id', '!=', $model->id)
            ->first();

        if ($existingInventory) {
            return $this->responseWithError('Another inventory for this product in the specified warehouse and storage already exists.', 422);
        }

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(Inventory $model)
    {
        $this->authorize('delete'.$this->model);

        // - the general stock
        $model->product()->decrement('stock', $model->stock);

        return $this->responseWithSuccess($model->delete());
    }
}
