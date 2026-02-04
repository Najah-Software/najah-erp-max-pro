<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('project_task_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->onDelete('cascade');
            $table->date('time_log_date');
            $table->time('from_time');
            $table->time('to_time');
            $table->decimal('hours', 8, 2);
            $table->text('description')->nullable();
            $table->enum('billing_status', ['Billable', 'Non-Billable'])->default('Billable');
            $table->decimal('billing_rate', 15, 2)->default(0);
            $table->decimal('billing_amount', 15, 2)->default(0);
            $table->string('status')->default('Draft'); // Draft, Submitted, Approved, Rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['company_id', 'project_id']);
            $table->index('employee_id');
            $table->index('time_log_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_logs');
    }
};
