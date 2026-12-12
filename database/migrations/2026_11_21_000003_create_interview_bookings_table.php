<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->constrained()->restrictOnDelete();
            $table->foreignId('application_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->index('interview_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_bookings');
    }
};
