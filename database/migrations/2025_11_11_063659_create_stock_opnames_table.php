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
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Inventory\Inventory::class)->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedBigInteger('initial_stock');
            $table->unsignedBigInteger('counted_stock');
            $table->bigInteger('difference')->default(0);
            $table->float('cogs', 15, 2)->default(0);
            $table->float('total', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
