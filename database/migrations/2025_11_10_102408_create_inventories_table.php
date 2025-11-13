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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Master\Product::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\Master\Warehouse::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\Master\WarehouseStorage::class)->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('stock')->default(0);
            $table->unsignedBigInteger('min_stock')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
