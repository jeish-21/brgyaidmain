<?php

use App\Support\AuditTrailHash;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->string('chain_key', 100)->default('system');
            $table->char('previous_hash', 64)->nullable();
            $table->char('record_hash', 64)->nullable();
            $table->index(['chain_key', 'id']);
        });

        Schema::create('audit_chain_states', function (Blueprint $table): void {
            $table->string('chain_key', 100)->primary();
            $table->char('latest_hash', 64)->nullable();
            $table->timestamps();
        });

        $latestHashes = [];
        DB::table('audit_logs')->orderBy('id')->chunkById(500, function ($records) use (&$latestHashes): void {
            foreach ($records as $record) {
                $chainKey = AuditTrailHash::chainKey($record->barangay_id === null ? null : (int) $record->barangay_id);
                $record->chain_key = $chainKey;
                $previousHash = $latestHashes[$chainKey] ?? null;
                $hash = AuditTrailHash::calculate((array) $record, $previousHash);

                DB::table('audit_logs')->where('id', $record->id)->update([
                    'chain_key' => $chainKey,
                    'previous_hash' => $previousHash,
                    'record_hash' => $hash,
                ]);
                $latestHashes[$chainKey] = $hash;
            }
        });

        $timestamp = now();
        foreach ($latestHashes as $chainKey => $hash) {
            DB::table('audit_chain_states')->insert([
                'chain_key' => $chainKey,
                'latest_hash' => $hash,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_chain_states');

        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->dropIndex(['chain_key', 'id']);
            $table->dropColumn(['chain_key', 'previous_hash', 'record_hash']);
        });
    }
};
