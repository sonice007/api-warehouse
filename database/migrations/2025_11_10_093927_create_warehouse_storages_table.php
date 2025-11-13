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
        Schema::create('warehouse_storages', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Master\Warehouse::class)->constrained()->cascadeOnDelete();
            $table->string('type')->comment('e.g., shelf, bin, pallet');
            $table->string('code')->nullable()->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('capacity')->default(0);
            $table->unsignedBigInteger('capacity_used')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_storages');
    }
};
