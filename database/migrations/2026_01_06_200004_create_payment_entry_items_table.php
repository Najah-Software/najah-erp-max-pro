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
        Schema::create('payment_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_entry_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('restrict');
            $table->string('account_code');
            $table->string('account_name');
            $table->string('reference_type')->nullable(); // Sales Invoice, Purchase Invoice
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_no')->nullable();
            $table->decimal('outstanding_amount', 15, 2)->default(0);
            $table->decimal('allocated_amount', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index('payment_entry_id');
            $table->index('account_id');
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_entry_items');
    }
};
