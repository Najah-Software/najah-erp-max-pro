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
        Schema::create('gl_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->date('posting_date');
            $table->dateTime('posting_time');
            $table->foreignId('account_id')->constrained()->onDelete('restrict');
            $table->string('account_code');
            $table->string('account_name');
            $table->string('voucher_type'); // Sales Invoice, Purchase Invoice, Journal Entry, Payment Entry
            $table->string('voucher_no');
            $table->unsignedBigInteger('voucher_id')->nullable();
            $table->enum('entry_type', ['Debit', 'Credit']);
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('party_type')->nullable(); // Customer, Supplier
            $table->unsignedBigInteger('party_id')->nullable();
            $table->string('fiscal_year')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['company_id', 'account_id', 'posting_date']);
            $table->index(['voucher_type', 'voucher_no']);
            $table->index('posting_date');
            $table->index(['party_type', 'party_id']);
            $table->index('fiscal_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gl_entries');
    }
};
