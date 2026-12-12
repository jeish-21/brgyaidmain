<?php

namespace App\Support;

use DateTimeInterface;

class AuditTrailHash
{
    public static function calculate(array $record, ?string $previousHash): string
    {
        $createdAt = $record['created_at'] ?? null;
        if ($createdAt instanceof DateTimeInterface) {
            $createdAt = $createdAt->format('Y-m-d H:i:s');
        }

        $payload = [
            'chain_key' => $record['chain_key'] ?? 'system',
            'previous_hash' => $previousHash,
            'actor_name' => $record['actor_name'] ?? null,
            'action' => $record['action'] ?? '',
            'module' => $record['module'] ?? '',
            'description' => $record['description'] ?? '',
            'ip_address' => $record['ip_address'] ?? null,
            'user_agent' => $record['user_agent'] ?? null,
            'created_at' => $createdAt,
        ];

        return hash('sha256', json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        ));
    }

    public static function chainKey(?int $barangayId): string
    {
        return $barangayId === null ? 'system' : 'barangay:'.$barangayId;
    }
}
