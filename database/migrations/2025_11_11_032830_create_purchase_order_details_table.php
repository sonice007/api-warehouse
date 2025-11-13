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
        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Inventory\PurchaseOrder\PurchaseOrder::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\Inventory\Inventory::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\Master\WarehouseStorage::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(App\Models\Master\Product::class)->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('quantity')->default(0);
            $table->float('price', 15, 2)->default(0);
            $table->float('subtotal', 15, 2)->default(0);
            $table->string('discount_type')->nullable();
            $table->float('discount_rate', 5, 2)->default(0);
            $table->float('discount_value', 15, 2)->default(0);
            $table->float('tax_rate', 5, 2)->default(0);
            $table->float('tax_value', 15, 2)->default(0);
            $table->float('total', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_details');
    }
};
