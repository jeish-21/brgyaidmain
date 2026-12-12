<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->string('academic_year', 9)->nullable();
            $table->string('year_level', 50)->nullable();
            $table->index(['barangay_id', 'academic_year', 'scholarship_type'], 'applications_report_filters_index');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->dropIndex('applications_report_filters_index');
            $table->dropColumn(['academic_year', 'year_level']);
        });
    }
};
