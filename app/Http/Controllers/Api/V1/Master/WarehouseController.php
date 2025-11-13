<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Warehouse;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Warehouse::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = Warehouse::query();

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('status', $request->status);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'code',
                'name',
                'address',
                'description',
                'latitude',
                'longitude',
                'status',
            ],
            orderBy: $request?->orderBy ?? 'updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(Warehouse $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|boolean',
        ]);
        $model = Warehouse::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, Warehouse $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code,'.$model->id,
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|boolean',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(Warehouse $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
