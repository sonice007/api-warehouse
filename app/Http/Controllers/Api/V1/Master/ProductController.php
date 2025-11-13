<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Product;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Product::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = Product::query()
            ->leftJoin('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->select(
                'products.*',
                'product_categories.name as category_name',
            );

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('products.status', $request->status);
        }

        // Filter by product_category_id if provided
        if ($request->has('product_category_id')) {
            $model->where('products.product_category_id', $request->product_category_id);
        }

        // Filter low stock products if requested
        if ($request->has('low_stock') && $request->low_stock) {
            $model->whereColumn('products.stock', '<=', 'products.min_stock');
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'product_categories.name',
                'products.sku',
                'products.name',
                'products.description',
                'products.price',
                'products.stock',
                'products.min_stock',
                'products.unit',
                'products.status',
            ],
            orderBy: $request?->orderBy ?? 'products.updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(Product $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model->load);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'product_category_id' => 'nullable|exists:product_categories,id',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'status' => 'required|boolean',
        ]);
        $model = Product::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, Product $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'product_category_id' => 'nullable|exists:product_categories,id',
            'sku' => 'nullable|string|max:100|unique:products,sku,'.$model->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'status' => 'required|boolean',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(Product $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
