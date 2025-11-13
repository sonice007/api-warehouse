<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forecastings', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Master\Product::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\Inventory\Inventory::class)->nullable()->constrained()->cascadeOnDelete();
            $table->json('latest_3_months');
            $table->float('alpha')->default(0.5);
            $table->float('forecast_next_month');
            $table->dateTime('forecasted_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecastings');
    }
};
