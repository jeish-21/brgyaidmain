<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value', 'updated_by', 'barangay_id'];

    public static function getValue(string $key, string $default, ?int $barangayId = null): string
    {
        $query = static::query()->where('key', $key);
        if ($barangayId !== null) {
            $scopedValue = (clone $query)->where('barangay_id', $barangayId)->value('value');
            if ($scopedValue !== null) {
                return $scopedValue;
            }
        }

        return $query->whereNull('barangay_id')->value('value') ?? $default;
    }
}
