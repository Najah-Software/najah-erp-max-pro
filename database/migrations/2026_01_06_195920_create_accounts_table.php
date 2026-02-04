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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('account_code')->unique();
            $table->string('account_name');
            $table->foreignId('account_type_id')->constrained()->onDelete('restrict');
            $table->foreignId('parent_account_id')->nullable()->constrained('accounts')->onDelete('cascade');
            $table->string('root_type'); // Asset, Liability, Equity, Income, Expense
            $table->boolean('is_group')->default(false);
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->string('currency')->default('BDT');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_frozen')->default(false);
            $table->boolean('is_system')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'account_code']);
            $table->index('account_type_id');
            $table->index('root_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
