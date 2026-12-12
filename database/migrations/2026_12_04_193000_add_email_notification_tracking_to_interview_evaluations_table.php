<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_evaluations', function (Blueprint $table): void {
            $table->string('email_notification_status', 20)->nullable();
            $table->timestamp('email_notified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('interview_evaluations', function (Blueprint $table): void {
            $table->dropColumn(['email_notification_status', 'email_notified_at']);
        });
    }
};
