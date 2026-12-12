<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('barangay');
            $table->string('contact_number', 50);
            $table->string('email')->nullable();
            $table->decimal('monthly_income', 12, 2);
            $table->string('scholarship_type');
            $table->string('school');
            $table->string('course');
            $table->string('gwa', 10);
            $table->text('documents')->nullable();
            $table->string('status')->default('Document Review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};