<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('parent_category_id')->nullable()->constrained('asset_categories')->onDelete('cascade');
            $table->decimal('depreciation_rate', 5, 2)->default(0);
            $table->string('depreciation_method')->default('Straight Line'); // Straight Line, Written Down Value
            $table->integer('useful_life_years')->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('asset_code')->unique();
            $table->string('asset_name');
            $table->foreignId('asset_category_id')->constrained('asset_categories')->onDelete('restrict');
            $table->string('status')->default('Draft'); // Draft, Active, Disposed, Under Maintenance
            $table->date('purchase_date');
            $table->decimal('purchase_amount', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->decimal('depreciation_amount', 15, 2)->default(0);
            $table->decimal('accumulated_depreciation', 15, 2)->default(0);
            $table->string('location')->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('set null');
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->string('serial_no')->nullable();
            $table->string('model_no')->nullable();
            $table->date('warranty_expiry_date')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'status']);
            $table->index('asset_category_id');
        });

        Schema::create('asset_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->string('maintenance_type'); // Preventive, Corrective, Inspection
            $table->date('scheduled_date');
            $table->date('completion_date')->nullable();
            $table->string('status')->default('Scheduled'); // Scheduled, In Progress, Completed, Cancelled
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('cost', 15, 2)->default(0);
            $table->foreignId('service_provider_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['asset_id', 'status']);
        });

        Schema::create('asset_depreciations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->date('depreciation_date');
            $table->decimal('depreciation_amount', 15, 2);
            $table->decimal('accumulated_depreciation', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->onDelete('set null');
            $table->string('status')->default('Draft'); // Draft, Posted, Cancelled
            $table->timestamps();
            
            $table->index(['asset_id', 'depreciation_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_depreciations');
        Schema::dropIfExists('asset_maintenances');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('asset_categories');
    }
};
