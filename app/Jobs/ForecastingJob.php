<?php

namespace App\Jobs;

use App\Models\Forecasting\Forecasting;
use App\Models\Inventory\Inventory;
use App\Models\Inventory\SalesOrder\SalesOrder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ForecastingJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get all inventory items
        $inventories = Inventory::all();

        // Alpha
        $alpha = 0.3;

        // Loop through each inventory item and perform forecasting with exponential smoothing
        foreach ($inventories as $inventory) {
            // Get 3 months of historical data
            $historicalData = SalesOrder::where('inventory_id', $inventory->id)
                ->where('created_at', '>=', now()->subMonths(3))
                ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(quantity) as total_quantity')
                ->groupByRaw('YEAR(created_at), MONTH(created_at)')
                ->orderBy('created_at')
                ->pluck('total_quantity')
                ->toArray();

            if (count($historicalData) < 1) {
                // Not enough data to perform forecasting use current month as forecast
                $forecast = end($historicalData) ?? 0;
            } else {
                // Initialize forecast with the first data point
                $forecast = $historicalData[0];

                // Apply exponential smoothing
                for ($i = 1; $i < count($historicalData); $i++) {
                    $forecast = $alpha * $historicalData[$i] + (1 - $alpha) * $forecast;
                }
            }

            // Save or update the forecast value in the inventory item
            Forecasting::create([
                'product_id' => $inventory->product_id,
                'inventory_id' => $inventory->id,
                'latest_3_months' => json_encode($historicalData),
                'alpha' => $alpha,
                'forecast_next_month' => round($forecast),
                'forecasted_at' => now(),
            ]);
        }
    }
}
