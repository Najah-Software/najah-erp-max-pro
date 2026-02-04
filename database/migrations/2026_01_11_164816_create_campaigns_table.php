<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('campaign_name');
            $table->string('campaign_code')->unique();
            $table->enum('campaign_type', ['Email', 'SMS', 'Social Media', 'Advertisement', 'Event', 'Other'])->default('Email');
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('budget', 15, 2)->default(0);
            $table->decimal('actual_cost', 15, 2)->default(0);
            $table->integer('expected_leads')->default(0);
            $table->integer('actual_leads')->default(0);
            $table->integer('expected_opportunities')->default(0);
            $table->integer('actual_opportunities')->default(0);
            $table->string('status')->default('Planning'); // Planning, In Progress, Completed, Cancelled
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'campaign_code']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
