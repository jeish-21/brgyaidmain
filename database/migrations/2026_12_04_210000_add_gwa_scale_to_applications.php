<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->string('gwa_scale', 30)->nullable()->after('gwa');
            $table->index(['barangay_id', 'gwa_scale'], 'applications_gwa_scale_index');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->dropIndex('applications_gwa_scale_index');
            $table->dropColumn('gwa_scale');
        });
    }
};
