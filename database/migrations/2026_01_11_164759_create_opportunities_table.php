<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('opportunity_code')->unique();
            $table->string('opportunity_name');
            $table->foreignId('lead_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('opportunity_type', ['Sales', 'Maintenance', 'Support'])->default('Sales');
            $table->enum('stage', ['Prospecting', 'Qualification', 'Needs Analysis', 'Value Proposition', 'Id. Decision Makers', 'Perception Analysis', 'Proposal/Price Quote', 'Negotiation/Review', 'Closed Won', 'Closed Lost'])->default('Prospecting');
            $table->decimal('expected_value', 15, 2)->default(0);
            $table->decimal('probability', 5, 2)->default(0); // Percentage
            $table->date('expected_closing_date')->nullable();
            $table->date('actual_closing_date')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('Open'); // Open, Won, Lost, Cancelled
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'opportunity_code']);
            $table->index('stage');
            $table->index('status');
            $table->index('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
