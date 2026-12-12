<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_exports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('format', 20);
            $table->string('file_name');
            $table->string('file_path');
            $table->json('filters');
            $table->json('sections')->nullable();
            $table->char('sha256', 64);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();

            $table->index(['barangay_id', 'created_at'], 'report_exports_barangay_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_exports');
    }
};
