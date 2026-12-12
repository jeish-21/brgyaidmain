<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_renewals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('application_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('applicant_name');
            $table->string('beneficiary_type')->nullable();
            $table->string('school')->nullable();
            $table->string('course')->nullable();
            $table->string('academic_year', 9);
            $table->string('status', 30)->default('eligible');
            $table->string('renewal_gwa', 10)->nullable();
            $table->string('grades_document_path')->nullable();
            $table->timestamp('grades_submitted_at')->nullable();
            $table->timestamp('decision_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['application_id', 'academic_year'], 'scholarship_renewals_application_year_unique');
            $table->index(['barangay_id', 'academic_year', 'status'], 'scholarship_renewals_report_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_renewals');
    }
};
