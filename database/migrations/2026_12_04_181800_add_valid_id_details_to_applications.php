<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('valid_id_path')->nullable();
            $table->string('valid_id_type', 50)->nullable();
            $table->text('valid_id_number')->nullable();
            $table->date('valid_id_expiration_date')->nullable();
            $table->timestamp('valid_id_saved_at')->nullable();
            $table->timestamp('valid_id_submitted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'valid_id_path',
                'valid_id_type',
                'valid_id_number',
                'valid_id_expiration_date',
                'valid_id_saved_at',
                'valid_id_submitted_at',
            ]);
        });
    }
};
