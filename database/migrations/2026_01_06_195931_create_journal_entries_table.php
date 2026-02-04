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
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('entry_no')->unique();
            $table->date('entry_date');
            $table->string('voucher_type')->nullable(); // Journal Entry, Opening Entry, etc.
            $table->string('reference_no')->nullable();
            $table->text('reference_doc_no')->nullable(); // Reference to source document
            $table->string('reference_doc_type')->nullable(); // Sales Invoice, Purchase Invoice, etc.
            $table->decimal('total_debit', 15, 2)->default(0);
            $table->decimal('total_credit', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->string('status')->default('Draft'); // Draft, Submitted, Posted, Cancelled
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('posted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'entry_no']);
            $table->index('entry_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
