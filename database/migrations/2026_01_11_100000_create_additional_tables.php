<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stock Entries
        if (!Schema::hasTable('stock_entries')) {
            Schema::create('stock_entries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
                $table->string('entry_no')->unique();
                $table->string('stock_entry_type'); // Material Receipt, Material Issue, Material Transfer
                $table->date('posting_date');
                $table->foreignId('source_warehouse_id')->nullable()->constrained('warehouses')->onDelete('set null');
                $table->foreignId('target_warehouse_id')->nullable()->constrained('warehouses')->onDelete('set null');
                $table->text('remarks')->nullable();
                $table->string('status')->default('Draft'); // Draft, Submitted, Cancelled
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Stock Entry Items
        if (!Schema::hasTable('stock_entry_items')) {
            Schema::create('stock_entry_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('stock_entry_id')->constrained()->onDelete('cascade');
                $table->foreignId('item_id')->constrained()->onDelete('restrict');
                $table->decimal('qty', 15, 3);
                $table->decimal('rate', 15, 2)->default(0);
                $table->decimal('amount', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        // Quotations
        if (!Schema::hasTable('quotations')) {
            Schema::create('quotations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
                $table->string('quotation_no')->unique();
                $table->foreignId('customer_id')->constrained()->onDelete('restrict');
                $table->date('quotation_date');
                $table->date('valid_till')->nullable();
                $table->text('remarks')->nullable();
                $table->string('status')->default('Draft');
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Quotation Items
        if (!Schema::hasTable('quotation_items')) {
            Schema::create('quotation_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quotation_id')->constrained()->onDelete('cascade');
                $table->foreignId('item_id')->constrained()->onDelete('restrict');
                $table->decimal('qty', 15, 3);
                $table->decimal('rate', 15, 2);
                $table->decimal('amount', 15, 2);
                $table->timestamps();
            });
        }

        // Add missing columns to sales_orders
        if (Schema::hasTable('sales_orders')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('sales_orders', 'order_no')) {
                    $table->string('order_no')->unique()->after('id');
                }
                if (!Schema::hasColumn('sales_orders', 'order_date')) {
                    $table->date('order_date')->nullable()->after('customer_id');
                }
                if (!Schema::hasColumn('sales_orders', 'delivery_date')) {
                    $table->date('delivery_date')->nullable()->after('order_date');
                }
                if (!Schema::hasColumn('sales_orders', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
                if (!Schema::hasColumn('sales_orders', 'total_amount')) {
                    $table->decimal('total_amount', 15, 2)->default(0);
                }
                if (!Schema::hasColumn('sales_orders', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // Add missing columns to purchase_orders
        if (Schema::hasTable('purchase_orders')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('purchase_orders', 'order_no')) {
                    $table->string('order_no')->unique()->after('id');
                }
                if (!Schema::hasColumn('purchase_orders', 'order_date')) {
                    $table->date('order_date')->nullable()->after('supplier_id');
                }
                if (!Schema::hasColumn('purchase_orders', 'expected_date')) {
                    $table->date('expected_date')->nullable()->after('order_date');
                }
                if (!Schema::hasColumn('purchase_orders', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
                if (!Schema::hasColumn('purchase_orders', 'total_amount')) {
                    $table->decimal('total_amount', 15, 2)->default(0);
                }
                if (!Schema::hasColumn('purchase_orders', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // Add missing columns to journal_entries
        if (Schema::hasTable('journal_entries')) {
            Schema::table('journal_entries', function (Blueprint $table) {
                if (!Schema::hasColumn('journal_entries', 'entry_no')) {
                    $table->string('entry_no')->unique()->after('id');
                }
                if (!Schema::hasColumn('journal_entries', 'entry_type')) {
                    $table->string('entry_type')->nullable()->after('posting_date');
                }
                if (!Schema::hasColumn('journal_entries', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
                if (!Schema::hasColumn('journal_entries', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // Add missing columns to payment_entries
        if (Schema::hasTable('payment_entries')) {
            Schema::table('payment_entries', function (Blueprint $table) {
                if (!Schema::hasColumn('payment_entries', 'payment_no')) {
                    $table->string('payment_no')->unique()->after('id');
                }
                if (!Schema::hasColumn('payment_entries', 'payment_type')) {
                    $table->string('payment_type')->nullable()->after('payment_no');
                }
                if (!Schema::hasColumn('payment_entries', 'party_type')) {
                    $table->string('party_type')->nullable()->after('payment_type');
                }
                if (!Schema::hasColumn('payment_entries', 'customer_id')) {
                    $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
                }
                if (!Schema::hasColumn('payment_entries', 'supplier_id')) {
                    $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
                }
                if (!Schema::hasColumn('payment_entries', 'paid_amount')) {
                    $table->decimal('paid_amount', 15, 2)->default(0);
                }
                if (!Schema::hasColumn('payment_entries', 'paid_from_account_id')) {
                    $table->foreignId('paid_from_account_id')->nullable()->constrained('accounts')->onDelete('set null');
                }
                if (!Schema::hasColumn('payment_entries', 'paid_to_account_id')) {
                    $table->foreignId('paid_to_account_id')->nullable()->constrained('accounts')->onDelete('set null');
                }
                if (!Schema::hasColumn('payment_entries', 'reference_no')) {
                    $table->string('reference_no')->nullable();
                }
                if (!Schema::hasColumn('payment_entries', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
                if (!Schema::hasColumn('payment_entries', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('stock_entry_items');
        Schema::dropIfExists('stock_entries');
    }
};

