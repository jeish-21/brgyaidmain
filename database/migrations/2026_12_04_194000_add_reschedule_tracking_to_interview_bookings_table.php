<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_bookings', function (Blueprint $table): void {
            $table->timestamp('rescheduled_at')->nullable();
            $table->string('email_notification_status', 20)->nullable();
            $table->timestamp('email_notified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('interview_bookings', function (Blueprint $table): void {
            $table->dropColumn(['rescheduled_at', 'email_notification_status', 'email_notified_at']);
        });
    }
};
