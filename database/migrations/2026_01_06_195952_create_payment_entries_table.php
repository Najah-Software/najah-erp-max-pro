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
        Schema::create('payment_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('payment_no')->unique();
            $table->date('payment_date');
            $table->string('payment_type'); // Payment, Receipt
            $table->string('party_type'); // Customer, Supplier
            $table->unsignedBigInteger('party_id');
            $table->foreignId('payment_account_id')->constrained('accounts')->onDelete('restrict');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('mode_of_payment')->nullable(); // Cash, Bank, Cheque, Online
            $table->string('reference_no')->nullable();
            $table->date('reference_date')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('Draft'); // Draft, Submitted, Posted, Cancelled
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('posted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'payment_no']);
            $table->index(['party_type', 'party_id']);
            $table->index('payment_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_entries');
    }
};
