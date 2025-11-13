<?php

namespace App\Http\Controllers\Api\V1\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Inventory;
use App\Models\Inventory\InventoryStock;
use App\Models\Inventory\SalesOrder\SalesOrder;
use App\Models\Inventory\SalesOrder\SalesOrderDetail;
use App\Traits\WithGenerateReference;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesOrderController extends Controller
{
    use WithGenerateReference, WithGetFilterDataApi;

    protected string $model = SalesOrder::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = SalesOrder::query()
            ->join('warehouses', 'warehouses.id', '=', 'sales_orders.warehouse_id')
            ->select(
                'sales_orders.*',
                'warehouses.name as warehouse_name',
                'warehouses.code as warehouse_code',
            );

        // Filter by status if provided
        if ($request->has('status')) {
            $model->where('sales_orders.status', $request->status);
        }

        // Filter by warehouse_id if provided
        if ($request->has('warehouse_id')) {
            $model->where('sales_orders.warehouse_id', $request->warehouse_id);
        }

        // Filter by date range if provided
        if ($request->has('date_from')) {
            $model->whereDate('sales_orders.date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $model->whereDate('sales_orders.date', '<=', $request->date_to);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'warehouses.name',
                'warehouses.code',
                'sales_orders.reference',
                'sales_orders.ref_number',
                'sales_orders.date',
                'sales_orders.subtotal',
                'sales_orders.discount',
                'sales_orders.tax',
                'sales_orders.total',
                'sales_orders.partner',
                'sales_orders.notes',
            ],
            orderBy: $request?->orderBy ?? 'sales_orders.date',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(SalesOrder $model)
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
            'partner' => 'nullable|string|max:255',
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
                    model: new SalesOrder,
                    prefix: 'SA-',
                );
                $data['reference'] = $reference['code'];
                $data['ref_number'] = $reference['number'];

                // Create initial purchase order
                $salesOrder = SalesOrder::create($data);

                // Purchase order details
                $this->handleSalesOrderDetails(
                    salesOrder: $salesOrder,
                    data: $data,
                );

                // Refresh model to include details
                $return = $salesOrder->refresh();
            });

            return $this->responseWithCreated($return);
        } catch (\Exception $e) {
            return $this->responseWithError($e->getMessage(), 500);
        }
    }

    public function update(Request $request, SalesOrder $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'partner' => 'nullable|string|max:255',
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
                $this->handleSalesOrderDetails(
                    salesOrder: $model,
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

    public function destroy(SalesOrder $model)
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
                    $inventory->increment('stock', $detail->quantity);
                    $inventory->product()->increment('stock', $detail->quantity);
                }

                // Delete inventory stock history
                InventoryStock::query()
                    ->where('action_type', SalesOrder::class)
                    ->where('action_id', $model->id)
                    ->delete();

                // Delete detail
                $detail->delete();
            }

            // Delete the purchase order
            $model->delete();
        });

        return $this->responseWithSuccess();
    }

    // Handle purchase order details and inventory checks
    protected function handleSalesOrderDetails(SalesOrder $salesOrder, array $data): void
    {
        $subtotal = 0;
        $discount = 0;
        $tax = 0;
        $total = 0;

        // Clear existing details
        foreach ($salesOrder->details as $detail) {
            // inventory adjustments would go here -
            $inventory = Inventory::query()
                ->where('product_id', $detail->product_id)
                ->where('warehouse_id', $data['warehouse_id'])
                ->where('warehouse_storage_id', $detail->warehouse_storage_id ?? null)
                ->first();

            // Stock adjustment
            if ($inventory) {
                $inventory->increment('stock', $detail->quantity);
                $inventory->product()->increment('stock', $detail->quantity);
            }

            // Delete inventory stock history
            InventoryStock::query()
                ->where('action_type', SalesOrder::class)
                ->where('action_id', $salesOrder->id)
                ->where('inventory_id', $inventory?->id)
                ->where('product_id', $detail->product_id)
                ->delete();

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

            // Check if sufficient stock is available
            if ($inventory->stock < $detail['quantity']) {
                throw new \Exception('Insufficient stock for product ID '.$detail['product_id'].' in warehouse ID '.$data['warehouse_id'].'. Available stock: '.$inventory->stock.', Requested: '.$detail['quantity']);
            }

            // Attach detail to purchase order
            SalesOrderDetail::create([
                ...$detail,
                'inventory_id' => $inventory->id,
                'sales_order_id' => $salesOrder->id,
            ]);

            // Stock adjustment
            $inventory->decrement('stock', $detail['quantity']);
            $inventory->product()->decrement('stock', $detail['quantity']);

            // Accumulate totals
            $subtotal += $detail['subtotal'];
            $discount += $detail['discount_value'] ?? 0;
            $tax += $detail['tax_value'] ?? 0;
            $total += $detail['total'];

            // History log
            InventoryStock::create([
                'inventory_id' => $inventory->id,
                'product_id' => $inventory->product_id,
                'action_type' => SalesOrder::class,
                'action_id' => $salesOrder->id,
                'quantity' => $detail['quantity'],
                'notes' => 'Sales Order #'.$salesOrder->reference,
            ]);
        }

        // Update purchase order totals
        $salesOrder->update([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
        ]);
    }
}
