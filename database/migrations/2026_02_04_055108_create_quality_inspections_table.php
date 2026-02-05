<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('inspection_no')->unique();
            $table->string('reference_type')->nullable(); // Purchase Invoice, Sales Invoice, Stock Entry, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('inspection_type'); // Incoming, In Process, Outgoing
            $table->foreignId('item_id')->nullable()->constrained('items')->onDelete('set null');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('set null');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->date('inspection_date');
            $table->decimal('sample_size', 15, 3)->default(0);
            $table->decimal('accepted_qty', 15, 3)->default(0);
            $table->decimal('rejected_qty', 15, 3)->default(0);
            $table->string('status')->default('Draft'); // Draft, In Progress, Completed, Cancelled
            $table->string('result')->nullable(); // Pass, Fail, Conditional
            $table->text('remarks')->nullable();
            $table->foreignId('inspected_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'inspection_date']);
            $table->index('item_id');
            $table->index('status');
        });

        Schema::create('quality_inspection_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('quality_inspections')->onDelete('cascade');
            $table->string('parameter_name');
            $table->string('specification')->nullable();
            $table->string('unit')->nullable();
            $table->decimal('min_value', 15, 3)->nullable();
            $table->decimal('max_value', 15, 3)->nullable();
            $table->decimal('actual_value', 15, 3)->nullable();
            $table->string('result')->nullable(); // Pass, Fail
            $table->text('notes')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index('inspection_id');
        });

        Schema::create('quality_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('item_id')->nullable()->constrained('items')->onDelete('cascade');
            $table->string('specification')->nullable();
            $table->string('unit')->nullable();
            $table->decimal('min_value', 15, 3)->nullable();
            $table->decimal('max_value', 15, 3)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_parameters');
        Schema::dropIfExists('quality_inspection_parameters');
        Schema::dropIfExists('quality_inspections');
    }
};
