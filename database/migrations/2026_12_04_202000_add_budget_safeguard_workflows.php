<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budget_transactions', function (Blueprint $table): void {
            $table->timestamp('schedule_locked_at')->nullable();
        });

        Schema::create('budget_program_caps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barangay_id')->constrained()->cascadeOnDelete();
            $table->string('program', 100);
            $table->unsignedSmallInteger('fiscal_year');
            $table->decimal('cap_amount', 12, 2);
            $table->text('reason');
            $table->foreignId('set_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['barangay_id', 'program', 'fiscal_year']);
        });

        Schema::create('budget_safeguard_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barangay_id')->constrained()->cascadeOnDelete();
            $table->string('request_type', 40);
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('program', 100);
            $table->string('related_program', 100)->nullable();
            $table->foreignId('application_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2)->nullable();
            $table->text('reason');
            $table->string('status', 20)->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['request_type', 'status', 'fiscal_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_safeguard_requests');
        Schema::dropIfExists('budget_program_caps');

        Schema::table('budget_transactions', function (Blueprint $table): void {
            $table->dropColumn('schedule_locked_at');
        });
    }
};
