<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangays', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('address')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_number', 50)->nullable();
            $table->timestamps();
        });

        DB::table('barangays')->insertOrIgnore([
            ['name' => 'San Juan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sabang', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('barangays');
    }
};
