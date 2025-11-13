<?php

namespace App\Http\Controllers\Api\V1\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Inventory;
use App\Models\Inventory\InventoryStock;
use App\Models\Inventory\PurchaseOrder\PurchaseOrder;
use App\Models\Inventory\PurchaseOrder\PurchaseOrderDetail;
use App\Traits\WithGenerateReference;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    use WithGenerateReference, WithGetFilterDataApi;

    protected string $model = PurchaseOrder::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = PurchaseOrder::query()
            ->join('warehouses', 'warehouses.id', '=', 'purchase_orders.warehouse_id')
            ->select(
                'purchase_orders.*',
                'warehouses.name as warehouse_name',
                'warehouses.code as warehouse_code',
            );

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('purchase_orders.status', $request->status);
        }

        // Filter by warehouse_id if provided
        if ($request->has('warehouse_id')) {
            $model->where('purchase_orders.warehouse_id', $request->warehouse_id);
        }

        // Filter by date range if provided
        if ($request->has('date_from')) {
            $model->whereDate('purchase_orders.date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $model->whereDate('purchase_orders.date', '<=', $request->date_to);
        }

        // Filter by date_due range if provided
        if ($request->has('due_date_from')) {
            $model->whereDate('purchase_orders.due_date', '>=', $request->due_date_from);
        }

        if ($request->has('due_date_to')) {
            $model->whereDate('purchase_orders.due_date', '<=', $request->due_date_to);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'warehouses.name',
                'warehouses.code',
                'purchase_orders.reference',
                'purchase_orders.ref_number',
                'purchase_orders.date',
                'purchase_orders.due_date',
                'purchase_orders.subtotal',
                'purchase_orders.discount',
                'purchase_orders.tax',
                'purchase_orders.total',
                'purchase_orders.supplier',
                'purchase_orders.notes',
            ],
            orderBy: $request?->orderBy ?? 'purchase_orders.date',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(PurchaseOrder $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model->load(
            'warehouse',
            'details',
        ));
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:date',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string',

            // Details validation
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.warehouse_storage_id' => 'nullable|exists:warehouse_storages,id',
            'details.*.description' => 'nullable|string',
            'details.*.quantity' => 'required|integer|min:1',
            'details.*.price' => 'required|numeric|min:0',
            'details.*.subtotal' => 'required|numeric|min:0',
            'details.*.discount_type' => 'nullable|in:fixed,percentage',
            'details.*.discount_rate' => 'required_if:details.*.discount_type,percentage|nullable|numeric|min:0',
            'details.*.discount_value' => 'nullable|numeric|min:0',
            'details.*.tax_rate' => 'nullable|numeric|min:0',
            'details.*.tax_value' => 'nullable|numeric|min:0',
            'details.*.total' => 'required|numeric|min:0',
        ]);

        // Transaction to ensure data integrity
        try {
            $return = null;
            DB::transaction(function () use ($data, &$return) {
                // Generate reference number
                $reference = $this->generateReference(
                    model: new PurchaseOrder,
                    prefix: 'PO-',
                );
                $data['reference'] = $reference['code'];
                $data['ref_number'] = $reference['number'];

                // Create initial purchase order
                $purchaseOrder = PurchaseOrder::create($data);

                // Purchase order details
                $this->handlePurchaseOrderDetails(
                    purchaseOrder: $purchaseOrder,
                    data: $data,
                );

                // Refresh model to include details
                $return = $purchaseOrder->refresh();
            });

            return $this->responseWithCreated($return);
        } catch (\Exception $e) {
            return $this->responseWithError($e->getMessage(), 500);
        }
    }

    public function update(Request $request, PurchaseOrder $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:date',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string',

            // Details validation
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.warehouse_storage_id' => 'nullable|exists:warehouse_storages,id',
            'details.*.description' => 'nullable|string',
            'details.*.quantity' => 'required|integer|min:1',
            'details.*.price' => 'required|numeric|min:0',
            'details.*.subtotal' => 'required|numeric|min:0',
            'details.*.discount_type' => 'nullable|in:fixed,percentage',
            'details.*.discount_rate' => 'required_if:details.*.discount_type,percentage|nullable|numeric|min:0',
            'details.*.discount_value' => 'nullable|numeric|min:0',
            'details.*.tax_rate' => 'nullable|numeric|min:0',
            'details.*.tax_value' => 'nullable|numeric|min:0',
            'details.*.total' => 'required|numeric|min:0',
        ]);

        // Transaction to ensure data integrity
        try {
            $return = null;
            DB::transaction(function () use ($data, $model, &$return) {
                // Purchase order details
                $this->handlePurchaseOrderDetails(
                    purchaseOrder: $model,
                    data: $data,
                );

                // Update purchase order
                $model->update($data);

                // Refresh model to include details
                $return = $model->refresh();
            });

            return $this->responseWithCreated($model);
        } catch (\Exception $e) {
            return $this->responseWithError($e->getMessage(), 500);
        }

        return $this->responseWithSuccess($model);
    }

    public function destroy(PurchaseOrder $model)
    {
        $this->authorize('delete'.$this->model);

        // Stock adjustment and detail deletion would go here
        DB::transaction(function () use ($model) {
            foreach ($model->details as $detail) {
                $inventory = Inventory::query()
                    ->where('product_id', $detail->product_id)
                    ->where('warehouse_id', $model->warehouse_id)
                    ->where('warehouse_storage_id', $detail->warehouse_storage_id ?? null)
                    ->first();

                // Stock adjustment
                if ($inventory) {
                    $inventory->decrement('stock', $detail->quantity);
                    $inventory->product()->decrement('stock', $detail->quantity);
                }

                // Delete detail
                $detail->delete();
            }

            // Delete inventory stock history
            InventoryStock::query()
                ->where('action_type', PurchaseOrder::class)
                ->where('action_id', $model->id)
                ->delete();

            // Delete the purchase order
            $model->delete();
        });

        return $this->responseWithSuccess();
    }

    // Handle purchase order details and inventory checks
    protected function handlePurchaseOrderDetails(PurchaseOrder $purchaseOrder, array $data): void
    {
        $subtotal = 0;
        $discount = 0;
        $tax = 0;
        $total = 0;

        // Clear existing details
        foreach ($purchaseOrder->details as $detail) {
            // inventory adjustments would go here -
            $inventory = Inventory::query()
                ->where('product_id', $detail->product_id)
                ->where('warehouse_id', $data['warehouse_id'])
                ->where('warehouse_storage_id', $detail->warehouse_storage_id ?? null)
                ->first();

            // Stock adjustment
            if ($inventory) {
                $inventory->decrement('stock', $detail->quantity);
                $inventory->product()->decrement('stock', $detail->quantity);
            }

            // Delete inventory stock history
            InventoryStock::query()
                ->where('action_type', PurchaseOrder::class)
                ->where('action_id', $purchaseOrder->id)
                ->where('inventory_id', $inventory?->id)
                ->where('product_id', $detail->product_id)
                ->delete();

            // Delete detail
            $detail->delete();
        }

        foreach ($data['details'] as $detail) {
            // Check if inventory is available for the product in the specified warehouse
            $inventory = Inventory::query()
                ->where('product_id', $detail['product_id'])
                ->where('warehouse_id', $data['warehouse_id'])
                ->where('warehouse_storage_id', $detail['warehouse_storage_id'] ?? null)
                ->first();

            // If inventory does not exist, create it with zero stock
            if (! $inventory) {
                $inventory = Inventory::create([
                    'product_id' => $detail['product_id'],
                    'warehouse_id' => $data['warehouse_id'],
                    'warehouse_storage_id' => $detail['warehouse_storage_id'] ?? null,
                ]);
            }

            // Attach detail to purchase order
            PurchaseOrderDetail::create([
                ...$detail,
                'inventory_id' => $inventory->id,
                'purchase_order_id' => $purchaseOrder->id,
            ]);

            // Stock adjustment
            $inventory->increment('stock', $detail['quantity']);
            $inventory->product()->increment('stock', $detail['quantity']);

            // Accumulate totals
            $subtotal += $detail['subtotal'];
            $discount += $detail['discount_value'] ?? 0;
            $tax += $detail['tax_value'] ?? 0;
            $total += $detail['total'];

            // History log
            InventoryStock::create([
                'inventory_id' => $inventory->id,
                'product_id' => $inventory->product_id,
                'action_type' => PurchaseOrder::class,
                'action_id' => $purchaseOrder->id,
                'quantity' => $detail['quantity'],
                'notes' => 'Purchase Order #'.$purchaseOrder->reference,
            ]);
        }

        // Update purchase order totals
        $purchaseOrder->update([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
        ]);
    }
}
