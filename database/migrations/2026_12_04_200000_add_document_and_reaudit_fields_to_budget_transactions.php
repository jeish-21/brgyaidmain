<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budget_transactions', function (Blueprint $table): void {
            $table->string('supporting_document_path')->nullable();
            $table->timestamp('audit_flagged_at')->nullable();
            $table->text('audit_flag_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('budget_transactions', function (Blueprint $table): void {
            $table->dropColumn(['supporting_document_path', 'audit_flagged_at', 'audit_flag_note']);
        });
    }
};
