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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('item_code')->unique();
            $table->string('name');
            $table->string('barcode')->nullable();
            $table->foreignId('item_group_id')->nullable()->constrained()->onDelete('set null');
            $table->string('unit_of_measure')->default('PCS');
            $table->decimal('standard_rate', 15, 2)->default(0);
            $table->decimal('standard_cost', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_stock_item')->default(true);
            $table->boolean('is_sales_item')->default(true);
            $table->boolean('is_purchase_item')->default(true);
            $table->boolean('has_batch_no')->default(false);
            $table->boolean('has_serial_no')->default(false);
            $table->decimal('min_order_qty', 15, 2)->default(0);
            $table->decimal('reorder_level', 15, 2)->default(0);
            $table->decimal('reorder_qty', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'item_code']);
            $table->index('item_group_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
