<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->string('document_deficiency')->nullable();
            $table->text('document_review_notes')->nullable();
            $table->timestamp('document_reviewed_at')->nullable();
            $table->foreignId('document_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('document_reviewed_by');
            $table->dropColumn([
                'document_deficiency',
                'document_review_notes',
                'document_reviewed_at',
            ]);
        });
    }
};
