<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_evaluations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('interview_id')->constrained()->cascadeOnDelete();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('score', 5, 2)->nullable();
            $table->string('outcome', 30)->nullable();
            $table->string('attendance_status', 20)->default('attended');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['interview_id', 'application_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_evaluations');
    }
};
