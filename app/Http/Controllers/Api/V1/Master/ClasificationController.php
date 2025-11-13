<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Clasification;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ClasificationController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Clasification::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = Clasification::query();

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('status', $request->status);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'name',
                'amount',
                'description',
            ],
            orderBy: $request?->orderBy ?? 'updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(Clasification $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
        ]);
        $model = Clasification::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, Clasification $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(Clasification $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
