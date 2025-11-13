<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\WarehouseStorage;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class WarehouseStorageController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = WarehouseStorage::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = WarehouseStorage::query()
            ->join('warehouses', 'warehouse_storages.warehouse_id', '=', 'warehouses.id')
            ->select(
                'warehouse_storages.*',
                'warehouses.code as warehouse_code',
                'warehouses.name as warehouse_name',
            );

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('warehouse_storages.status', $request->status);
        }

        // Filter by warehouse_id if provided
        if ($request->has('warehouse_id')) {
            $model->where('warehouse_storages.warehouse_id', $request->warehouse_id);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'warehouses.code',
                'warehouses.name',
                'warehouse_storages.type',
                'warehouse_storages.code',
                'warehouse_storages.name',
                'warehouse_storages.description',
                'warehouse_storages.capacity',
                'warehouse_storages.capacity_used',
                'warehouse_storages.status',
            ],
            orderBy: $request?->orderBy ?? 'warehouse_storages.updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(WarehouseStorage $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'type' => 'required|string|max:50',
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|numeric|min:0',
            'status' => 'required|boolean',
        ]);
        $model = WarehouseStorage::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, WarehouseStorage $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'type' => 'required|string|max:50',
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|numeric|min:0',
            'status' => 'required|boolean',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(WarehouseStorage $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
