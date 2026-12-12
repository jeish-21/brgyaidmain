<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use App\Support\AuditTrailHash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use LogicException;

class AuditLog extends Model
{
    use BelongsToBarangay;

    protected static bool $recording = false;

    protected $fillable = [
        'barangay_id',
        'actor_id',
        'actor_name',
        'action',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'chain_key',
        'previous_hash',
        'record_hash',
    ];

    protected static function booted(): void
    {
        static::creating(function (): void {
            if (! static::$recording) {
                throw new LogicException('Audit events must be appended through AuditLog::record().');
            }
        });
        static::updating(fn () => throw new LogicException('Audit events are append-only.'));
        static::deleting(fn () => throw new LogicException('Audit events are append-only.'));
    }

    public static function record(string $action, string $module, string $description, ?int $barangayId = null): void
    {
        $actor = Auth::user();
        $barangayId = $actor?->barangay_id ?? $barangayId;

        $timestamp = now();
        $record = new static([
            'actor_id' => $actor?->getAuthIdentifier(),
            'barangay_id' => $barangayId,
            'chain_key' => AuditTrailHash::chainKey(
                $barangayId === null ? null : (int) $barangayId
            ),
            'actor_name' => $actor?->name ?? 'System',
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
        $record->forceFill([
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        DB::transaction(function () use ($record): void {
            $chainKey = $record->chain_key;
            $timestamp = now();
            DB::table('audit_chain_states')->insertOrIgnore([
                'chain_key' => $chainKey,
                'latest_hash' => null,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
            $chain = DB::table('audit_chain_states')
                ->where('chain_key', $chainKey)
                ->lockForUpdate()
                ->first();
            if (! $chain) {
                throw new LogicException('The audit hash-chain state could not be loaded.');
            }

            $record->previous_hash = $chain->latest_hash;
            $record->record_hash = AuditTrailHash::calculate(
                $record->getAttributes(),
                $record->previous_hash
            );
            static::$recording = true;
            try {
                $record->save();
            } finally {
                static::$recording = false;
            }

            DB::table('audit_chain_states')
                ->where('chain_key', $chainKey)
                ->update([
                    'latest_hash' => $record->record_hash,
                    'updated_at' => now(),
                ]);
        });
    }

    public static function verifyChainForBarangay(int $barangayId): array
    {
        return static::verifyChainForScope($barangayId);
    }

    public static function verifySystemChain(): array
    {
        return static::verifyChainForScope(null);
    }

    private static function verifyChainForScope(?int $barangayId): array
    {
        $chainKey = AuditTrailHash::chainKey($barangayId);
        $total = DB::table('audit_logs')->where('chain_key', $chainKey)->count();
        $previousHash = null;
        $verifiedCount = 0;
        $firstInvalidId = null;

        foreach (DB::table('audit_logs')
            ->where('chain_key', $chainKey)
            ->orderBy('id')
            ->cursor() as $record) {
            $recordHash = AuditTrailHash::calculate((array) $record, $previousHash);
            if ($record->previous_hash !== $previousHash
                || ! is_string($record->record_hash)
                || ! hash_equals($record->record_hash, $recordHash)) {
                $firstInvalidId = (int) $record->id;
                break;
            }

            $previousHash = $record->record_hash;
            $verifiedCount++;
        }

        $storedLatestHash = DB::table('audit_chain_states')
            ->where('chain_key', $chainKey)
            ->value('latest_hash');
        $stateMatches = $storedLatestHash === $previousHash;
        $tenantEventCount = DB::table('audit_logs')
            ->where('barangay_id', $barangayId)
            ->count();
        $scopeMatches = $tenantEventCount === (int) $total;

        return [
            'total' => (int) $total,
            'verified' => $verifiedCount,
            'first_invalid_id' => $firstInvalidId,
            'state_matches' => $stateMatches,
            'scope_matches' => $scopeMatches,
            'integrity_ok' => $verifiedCount === (int) $total && $stateMatches && $scopeMatches,
        ];
    }

    public static function criticalActions(): array
    {
        return ['failed', 'failed_login', 'security_alert', 'tampered'];
    }

    public static function warningActions(): array
    {
        return ['deleted', 'flagged', 'locked', 'postponed', 'rejected', 'requested'];
    }

    public static function severityForAction(string $action): string
    {
        if (in_array($action, self::criticalActions(), true)) {
            return 'critical';
        }

        return in_array($action, self::warningActions(), true) ? 'warning' : 'success';
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
