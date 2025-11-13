<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\ProductCategory;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProductCategory::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProductCategory::query();

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('status', $request->status);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'code',
                'name',
                'description',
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

    public function show(ProductCategory $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'code' => 'required|string|max:50|unique:product_categories,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);
        $model = ProductCategory::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProductCategory $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'code' => 'required|string|max:50|unique:product_categories,code,'.$model->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProductCategory $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
